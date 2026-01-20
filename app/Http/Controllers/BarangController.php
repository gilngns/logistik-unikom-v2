<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Aktivasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class BarangController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load([
            'profile.jabatan',
            'profile.bagian',
        ]);

        $user->jabatan_nama = $user->profile?->jabatan?->nama ?? '-';
        $user->bagian_nama  = $user->profile?->bagian?->nama ?? '-';

        return Inertia::render('BarangPengajuan/Index', [
            'title'    => 'Barang Pengajuan',
            'barang'   => Barang::all(),
            'user'     => $user,
            'aktivasi' => Aktivasi::all()
        ]);
    }

    // Tambah barang
    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'satuan'   => 'required|string|max:50',
            'jenis'    => 'required|in:tahunan,ujian,kelas',
            'kategori' => 'nullable|in:Habis Pakai,Tidak Habis Pakai',
        ]);

        $aktivasi = Aktivasi::where('jenis', $request->jenis)
            ->where('tahun', date('Y'))
            ->first();

        if (!$aktivasi || $aktivasi->status !== 'aktif') {
            return back()->withErrors([
                'msg' => 'Pengajuan ATK ' . ucfirst($request->jenis) . ' sedang ditutup.'
            ]);
        }

        Barang::create([
            'aktivasi_id' => $aktivasi->id,
            'nama'        => $request->nama,
            'satuan'      => $request->satuan,
            'kategori'    => $request->kategori,
            'jenis'       => $request->jenis,
        ]);

        return back()->with('success', 'Barang berhasil ditambahkan');
    }

    // Pake Update barang kalo mau nambahin fitur nya tinggal taro front end nya aja
    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'satuan'   => 'required|string|max:50',
            'jenis'    => 'required|in:tahunan,ujian,kelas',
            'kategori' => 'nullable|in:Habis Pakai,Tidak Habis Pakai',
        ]);

        $aktivasi = Aktivasi::where('jenis', $request->jenis)
            ->where('tahun', date('Y'))
            ->first();

        if (!$aktivasi || $aktivasi->status !== 'aktif') {
            return back()->withErrors([
                'msg' => 'Update barang gagal, pengajuan ' . ucfirst($request->jenis) . ' sedang ditutup.'
            ]);
        }

        $barang->update([
            'aktivasi_id' => $aktivasi->id,
            'nama'        => $request->nama,
            'satuan'      => $request->satuan,
            'kategori'    => $request->kategori, 
            'jenis'       => $request->jenis,
        ]);

        return back()->with('success', 'Barang berhasil diperbarui');
    }


    // Hapus barang
    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->back()->with('success', 'Barang berhasil dihapus');
    }
}
