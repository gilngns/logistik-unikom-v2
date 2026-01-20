<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Profile;
use App\Models\Jabatan;
use App\Models\Bagian;
use App\Models\SubBagian;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $i => $user) {
            $jabatanId = Jabatan::inRandomOrder()->value('id');
            $bagianId  = Bagian::where('jabatan_id', $jabatanId)->inRandomOrder()->value('id');
            $subBagianId = SubBagian::where('bagian_id', $bagianId)->inRandomOrder()->value('id');

            Profile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nip'           => 'NIP' . str_pad($i + 1, 5, '0', STR_PAD_LEFT),
                    'nama_lengkap'  => $user->username,
                    'jenis_kelamin' => fake()->randomElement(['Laki-laki', 'Perempuan']),
                    'jabatan_id'    => $jabatanId,
                    'bagian_id'     => $bagianId,
                    'sub_bagian_id' => $subBagianId,
                    'foto'          => 'default.png',
                ]
            );
        }
    }
}
