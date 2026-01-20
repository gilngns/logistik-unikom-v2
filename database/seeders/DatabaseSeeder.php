<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            JabatanSeeder::class,
            BagianSeeder::class,
            SubBagianSeeder::class,
            UserSeeder::class,
            ProfileSeeder::class,          
            BarangSeeder::class,
            AktivasiSeeder::class,
            PengumumanSeeder::class,
            ProfileSubBagianSeeder::class,
        ]);
    }
}
