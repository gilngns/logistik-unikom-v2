<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index(): \Inertia\Response
    {
        $me = Auth::user()->load([
            'profile.jabatan',
            'profile.bagian',
            'profile.bagian.jabatan',
            'profile.subBagian',
        ]);

        $me->jabatan_nama = $me->profile?->jabatan?->nama ?? '-';
        $me->bagian_nama  = $me->profile?->bagian?->nama  ?? '-';

        $users = User::with(['profile.jabatan', 'profile.bagian', 'profile.subBagian'])
            ->orderBy('id')
            ->get()
            ->map(function ($u) {
                return [
                    'id'       => $u->id,
                    'email'    => $u->email,
                    'username' => $u->username,
                    'profile'  => [
                        'nip'           => $u->profile?->nip,
                        'nama_lengkap'  => $u->profile?->nama_lengkap ?? $u->username,
                        'jenis_kelamin' => $u->profile?->jenis_kelamin,
                        'jabatan'       => $u->profile?->jabatan ? [
                            'id'   => $u->profile->jabatan->id,
                            'nama' => $u->profile->jabatan->nama,
                        ] : null,
                        'bagian'        => $u->profile?->bagian ? [
                            'id'         => $u->profile->bagian->id,
                            'nama'       => $u->profile->bagian->nama,
                            'jabatan_id' => $u->profile->bagian->jabatan_id,
                        ] : null,
                        'sub_bagian'    => $u->profile?->subBagian ? [
                            'id'   => $u->profile->subBagian->id,
                            'nama' => $u->profile->subBagian->nama,
                        ] : null,
                    ],
                ];
            });

        return Inertia::render('Users/Index', [
            'user'        => $me,
            'users'       => $users,
            'jabatans'    => \App\Models\Jabatan::all(['id','nama']),
            'bagians'     => \App\Models\Bagian::all(['id','nama','jabatan_id']),
            'sub_bagians' => \App\Models\SubBagian::all(['id','nama','bagian_id']),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'email'         => 'required|email|unique:users,email,' . $user->id,
            'username'      => 'required|string|unique:users,username,' . $user->id,
            'password'      => 'nullable|string|min:6',
            'nip'           => 'nullable|string|max:20',
            'nama_lengkap'  => 'nullable|string|max:255',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'jabatan_id'    => 'nullable|exists:jabatans,id',
            'bagian_id'     => 'nullable|exists:bagians,id',
            'sub_bagian_id' => 'nullable|exists:sub_bagians,id',
        ]);

        DB::transaction(function () use ($validated, $request, $user) {
            // update user
            $user->update([
                'email'    => $validated['email'],
                'username' => $validated['username'],
                'password' => $request->filled('password')
                    ? Hash::make($request->password)
                    : $user->password,
            ]);

            // update/create profile
            Profile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nip'           => $validated['nip'] ?? null,
                    'nama_lengkap'  => $validated['nama_lengkap'] ?? null,
                    'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                    'jabatan_id'    => $validated['jabatan_id'] ?? null,
                    'bagian_id'     => $validated['bagian_id'] ?? null,
                    'sub_bagian_id' => $validated['sub_bagian_id'] ?? null,
                ]
            );
        });

        return back()->with('success', 'User berhasil diupdate ✅');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'User berhasil dihapus ❌');
    }
}
