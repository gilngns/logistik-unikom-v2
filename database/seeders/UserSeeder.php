<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Profile;
use App\Models\Bagian;
use App\Models\Jabatan;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $bagians = Bagian::all();
        $jabatans = Jabatan::all();

        $admin = User::create([
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        Profile::create([
            'user_id' => $admin->id,
            'nip' => 'NIP' . str_pad($admin->id, 4, '0', STR_PAD_LEFT),
            'nama_lengkap' => 'Administrator',
            'jenis_kelamin' => 'Laki-laki',
            'jabatan_id' => $jabatans->random()->id ?? null,
            'bagian_id' => $bagians->random()->id ?? null,
            'foto' => 'default.png'
        ]);

        foreach ($bagians as $bagian) {
            for ($i = 1; $i <= 3; $i++) {
                $username = Str::slug($bagian->nama) . $bagian->id . $i; // dijamin unik
        
                $user = User::create([
                    'username' => $username,
                    'email' => $username . '@example.com',
                    'password' => Hash::make('password'),
                ]);
        
                Profile::create([
                    'user_id' => $user->id,
                    'nip' => 'NIP' . fake()->unique()->numerify('####'),
                    'nama_lengkap' => fake()->name(),
                    'jenis_kelamin' => fake()->randomElement(['Laki-laki', 'Perempuan']),
                    'jabatan_id' => $jabatans->random()->id ?? null,
                    'bagian_id' => $bagian->id,
                    'foto' => 'default.png'
                ]);
            }
        }
    }
}
