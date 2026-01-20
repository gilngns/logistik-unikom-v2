<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubBagianSeeder extends Seeder
{
    public function run(): void
    {
        $bagianIds = DB::table('bagians')->pluck('id', 'nama');

        $struktur = [
            "Fakultas Teknik dan Ilmu Komputer" => [
                "Program Studi Teknik Informatika",
                "Program Studi Sistem Informasi",
                "Manajemen Informatika",
                "Sistem Komputer",
                "Teknik Komputer",
                "Komputerisasi Akutansi",
                "Teknik Industri",
                "Teknik Arsitektur",
                "Perencanaan Wilayah & Kota",
                "Teknik Elektro",
                "Teknik Sipil",
                "Sistem Komputer Lab. Mikroprosesor",
                "Sistem Komputer Lab. Sistem Digital",
                "Sistem Komputer Lab. Fisika",
                "Sistem Komputer Lab. Elektronika",
            ],
            "Fakultas Ekonomi" => [
                "Manajemen",
                "Manajemen Pemasaran",
                "Manajemen Perbankan",
                "Akuntansi",
                "Akuntansi D3",
            ],
            "Fakultas Ilmu Sosial Dan Ilmu Politik" => [
                "Ilmu Komunikasi",
                "Ilmu Pemerintahan",
                "Ilmu Hubungan Internasional",
            ],
            "Fakultas Desain" => [
                "Desain Komunikasi Visual",
                "Desain Komunikasi Visual D3",
                "Desain Interior",
            ],
            "Fakultas Sastra" => [
                "Sastra Inggris",
                "Sastra Jepang",
            ],
            "Fakultas Hukum" => [
                "Ilmu Hukum",
            ],
        ];

        foreach ($struktur as $bagianNama => $subItems) {
            $bagianId = $bagianIds[$bagianNama] ?? null;
            if (!$bagianId) continue;

            foreach ($subItems as $val) {
                DB::table('sub_bagians')->insert([
                    'bagian_id' => $bagianId,
                    'nama' => $val,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
