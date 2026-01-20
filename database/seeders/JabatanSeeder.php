<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JabatanSeeder extends Seeder
{
    public function run(): void
    {
        $jabatans = [
            'Dekan',
            'Direktur',
            'Divisi',
            'Fakultas',
            'Kepala Biro & Kepala Bagian',
            'Koordinator UPT',
            'Laboratorium',
            'PascaSarjana',
            'Wakil Rektor',
        ];

        foreach ($jabatans as $jabatan) {
            DB::table('jabatans')->insert([
                'nama' => $jabatan,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
