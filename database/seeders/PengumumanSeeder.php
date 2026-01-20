<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengumuman;

class PengumumanSeeder extends Seeder
{
    public function run(): void
    {
        $pengumuman = [
            [
                'judul' => 'Pengumuman ATK Tahunan',
                'konten' => '<p>Pengajuan ATK Tahunan sudah dibuka.</p>',
                'foto' => null,
                'user_id' => 1,
            ],
            [
                'judul' => 'Pengumuman ATK Ujian',
                'konten' => '<p>Pengajuan ATK Ujian tersedia mulai minggu depan.</p>',
                'foto' => null,
                'user_id' => 1,
            ],
        ];

        foreach ($pengumuman as $p) {
            Pengumuman::create($p);
        }
    }
}
