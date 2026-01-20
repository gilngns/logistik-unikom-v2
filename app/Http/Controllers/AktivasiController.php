<?php

namespace App\Http\Controllers;

use App\Models\Aktivasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Response;
use Inertia\Inertia;

class AktivasiController extends Controller
{
    public function index(): Response
    {

        $user = Auth::user()->load([
            'profile.jabatan',
            'profile.bagian',
            'profile.bagian.jabatan',
        ]);

        $user->jabatan_nama = $user->profile?->jabatan?->nama ?? '-';
        $user->bagian_nama  = $user->profile?->bagian?->nama  ?? '-';
        
        $aktivasi = Aktivasi::orderByDesc('tahun')
            ->orderBy('jenis')
            ->get();

        return Inertia::render('Aktivasi', [
            'title'    => 'Aktivasi',
            'aktivasi' => $aktivasi,
            'user'     => $user,
        ]);
    }

    public function update(Request $request, $id)
    {
        $aktivasi = Aktivasi::findOrFail($id);

        if ($request->status === 'aktif') {
            $aktivasi->status = 'aktif';
            // Misalnya aktif untuk 7 hari ke depan
            $aktivasi->tanggal_berakhir = now()->addDays(7);
        } else {
            $aktivasi->status = 'nonaktif';
            // Kalau dinonaktifkan, tanggal berakhir = sekarang
            $aktivasi->tanggal_berakhir = now();
        }

        $aktivasi->save();

        return back()->with('success', 'Status berhasil diperbarui');
    }

}
