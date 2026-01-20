<?php

namespace App\Http\Controllers;

use App\Models\Bagian;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('profile');

        return Inertia::render('Profile/Index', [
            'user'     => $user,
            'jabatans' => \App\Models\Jabatan::select('id','nama')->get(),
            'bagians'  => \App\Models\Bagian::select('id','nama','jabatan_id')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'nip'           => 'nullable|string|max:20',
            'nama_lengkap'  => 'nullable|string|max:255',
            'jenis_kelamin' => 'nullable|string|max:20',
            'jabatan_id'    => 'nullable|exists:jabatans,id',
            'bagian_id'     => 'nullable|exists:bagians,id',
            'foto'          => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($user->profile && $user->profile->foto && $user->profile->foto !== 'default.png') {
                Storage::disk('public')->delete($user->profile->foto);
            }

            $data['foto'] = $request->file('foto')->store('profile', 'public');
        }

        $user->profile()->update($data);

        return back()->with('success', 'Profil berhasil diupdate ✅');
    }

    public function updateAccount(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|unique:users,email,' . Auth::id(),
            'username' => 'required|string|max:255|unique:users,username,' . Auth::id(),
            'password' => 'nullable|string|min:6',
        ]);

        $user = Auth::user();
        $user->email = $request->email;
        $user->username = $request->username;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Akun berhasil diperbarui ✅');
    }
}
