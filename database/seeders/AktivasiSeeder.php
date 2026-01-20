<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Aktivasi;

class AktivasiSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Aktivasi::insert([
            ['jenis' => 'tahunan', 'tahun' => 2025, 'status' => 'nonaktif', 'tanggal_berakhir' => '2025-08-23'],
            ['jenis' => 'ujian',   'tahun' => 2025, 'status' => 'nonaktif', 'tanggal_berakhir' => '2025-07-09'],
            ['jenis' => 'kelas',   'tahun' => 2025, 'status' => 'nonaktif', 'tanggal_berakhir' => '2025-03-07'],
        ]);
    }
}
