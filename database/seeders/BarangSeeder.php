<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;
use App\Models\Aktivasi;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $aktivasiTahunan = Aktivasi::firstOrCreate(
            ['jenis' => 'tahunan', 'tahun' => date('Y')],
            ['status' => 'aktif']
        );

        $barangs = [
            ['nama' => 'Kertas A4', 'satuan' => 'Rim', 'kategori' => 'Habis Pakai', 'jenis' => 'tahunan'],
            ['nama' => 'Bolpoin', 'satuan' => 'Box', 'kategori' => 'Habis Pakai', 'jenis' => 'ujian'],
            ['nama' => 'Spidol', 'satuan' => 'Pack', 'kategori' => 'Habis Pakai', 'jenis' => 'kelas'],
        ];

        foreach ($barangs as $barang) {
            Barang::create([
                ...$barang,
                'aktivasi_id' => $aktivasiTahunan->id,
            ]);
        }
    }
}
