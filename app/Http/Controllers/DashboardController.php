<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard.
     */
    public function index(): Response
    {
        // Ambil user + eager load relasi yang dibutuhkan sidebar & header
        $user = Auth::user()->load([
            'profile.jabatan',        // profile -> jabatan
            'profile.bagian',         // profile -> bagian (unit)
            'profile.bagian.jabatan', // bagian -> jabatan (fallback)
        ]);

        $stats = [
            [
                'title'    => 'Pengajuan ATK Tahunan',
                'value'    => Barang::where('jenis', 'tahunan')->count(),
                'subtitle' => (string) now()->year,
                'icon'     => 'fas fa-calendar-alt',
            ],
            [
                'title'    => 'Pengajuan ATK Ujian',
                'value'    => Barang::where('jenis', 'ujian')->count(),
                'subtitle' => now()->year . '/' . (now()->year + 1),
                'icon'     => 'fas fa-pencil-alt',
            ],
            [
                'title'    => 'Pengajuan ATK Kelas',
                'value'    => Barang::where('jenis', 'kelas')->count(),
                'subtitle' => now()->year . '/' . (now()->year + 1),
                'icon'     => 'fas fa-chalkboard',
            ],
        ];

        return Inertia::render('Dashboard', [
            'title' => 'Dashboard',
            'user'  => $user,
            'stats' => $stats,
        ]);
    }
}
