<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;
use App\Models\SubBagian;

class ProfileSubBagianSeeder extends Seeder
{
    public function run(): void
    {
        Profile::whereNull('sub_bagian_id')
            ->orWhere('sub_bagian_id', '')
            ->chunk(50, function ($profiles) {
                foreach ($profiles as $profile) {
                    if (!$profile->bagian_id) continue;

                    // ambil semua sub_bagian berdasarkan bagian_id
                    $subBagians = SubBagian::where('bagian_id', $profile->bagian_id)->pluck('id');

                    if ($subBagians->isNotEmpty()) {
                        $profile->update([
                            'sub_bagian_id' => $subBagians->random(),
                        ]);
                    }
                }
            });

        $this->command->info("✅ Semua profile sudah diisi sub_bagian sesuai fakultasnya (jika ada datanya).");
    }
}
