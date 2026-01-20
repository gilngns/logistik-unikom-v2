<?php

use App\Http\Controllers\AktivasiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Splash'); 
});

// ✅ Group untuk semua route yang butuh login & verifikasi
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Barang Pengajuan (CRUD)
    Route::get('/barang-pengajuan', [BarangController::class, 'index'])->name('barang.index');
    Route::post('/barang-pengajuan', [BarangController::class, 'store'])->name('barang.store');
    Route::put('/barang-pengajuan/{barang}', [BarangController::class, 'update'])->name('barang.update');
    Route::delete('/barang-pengajuan/{barang}', [BarangController::class, 'destroy'])->name('barang.destroy');

   // Profile
    Route::get('/profil', [ProfileController::class, 'index'])->middleware('auth');
    Route::post('/profil/update', [ProfileController::class, 'update'])->name('profil.update');
    Route::post('/akun/update', [ProfileController::class, 'updateAccount'])->name('akun.update');

   // Pengumuman (CRUD)
   Route::resource('pengumuman', PengumumanController::class);

   // Aktivasi (CRUD)
   Route::resource('aktivasi', AktivasiController::class)->only(['index', 'update']);

    // Manajemen User (CRUD) - hanya untuk admin
    Route::resource('manajemen-user', UserController::class)
    ->parameters(['manajemen-user' => 'user'])
    ->only(['index', 'update', 'destroy']);


});

require __DIR__.'/auth.php';
