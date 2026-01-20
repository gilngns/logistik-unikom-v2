<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class PengumumanController extends Controller
{
    public function index(): Response
    {
        // User login + relasi (buat sidebar/header)
        $user = Auth::user()->load([
            'profile.jabatan',
            'profile.bagian',
            'profile.bagian.jabatan',
        ]);

        // Field siap pakai
        $user->jabatan_nama = $user->profile?->jabatan?->nama ?? '-';
        $user->bagian_nama  = $user->profile?->bagian?->nama  ?? '-';

        // Ambil pengumuman + author profile & flatten biar enak di Vue
        $pengumuman = Pengumuman::with([
                'user.profile.jabatan',
                'user.profile.bagian',
            ])
            ->latest()
            ->get()
            ->map(function ($p) {
                return [
                    'id'         => $p->id,
                    'judul'      => $p->judul,
                    'konten'     => $p->konten,
                    'foto'       => $p->foto,
                    'created_at' => $p->created_at, // format di Vue kalau mau
                    'author'     => [
                        'id'      => $p->user?->id,
                        'nama'    => $p->user?->profile?->nama_lengkap ?? $p->user?->username ?? '-',
                        'jabatan' => $p->user?->profile?->jabatan?->nama ?? '-',
                        'bagian'  => $p->user?->profile?->bagian?->nama  ?? '-',
                        'foto'    => $p->user?->profile?->foto ? '/storage/'.$p->user->profile->foto : null,
                    ],
                ];
            });

        return Inertia::render('Pengumuman/Index', [
            'title'      => 'Pengumuman',
            'pengumuman' => $pengumuman,
            'user'       => $user,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'foto'   => 'nullable|image|max:2048',
        ]);

        $fotoPath = $request->hasFile('foto')
            ? $request->file('foto')->store('pengumuman', 'public')
            : null;

        $pengumuman = Pengumuman::create([
            'judul'   => $request->judul,
            'konten'  => $request->konten,
            'foto'    => $fotoPath,
            'user_id' => auth()->id(),
        ]);

        $pengumuman->load('user.profile');

        if ($request->wantsJson()) {
            return response()->json([
                'success'     => true,
                'pengumuman'  => $pengumuman,
            ]);
        }

        return back()->with('success', 'Pengumuman berhasil dibuat');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'foto'   => 'nullable|image|max:2048',
        ]);

        $pengumuman = Pengumuman::findOrFail($id);

        // ✅ Hapus foto lama kalau ada file baru
        if ($request->hasFile('foto')) {
            if ($pengumuman->foto && Storage::disk('public')->exists($pengumuman->foto)) {
                Storage::disk('public')->delete($pengumuman->foto);
            }
            $data['foto'] = $request->file('foto')->store('pengumuman', 'public');
        }

        $pengumuman->update($data);

        return back()->with('success', 'Pengumuman berhasil diperbarui');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        // ✅ Hapus foto juga kalau ada
        if ($pengumuman->foto && Storage::disk('public')->exists($pengumuman->foto)) {
            Storage::disk('public')->delete($pengumuman->foto);
        }

        $pengumuman->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus');
    }
}
