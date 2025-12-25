<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WaliSiswa;
use App\Models\User;
use App\Models\Siswa;

class WaliSiswaSeeder extends Seeder
{
    public function run(): void
    {
        $userWali = User::where('role', 'wali_siswa')->first();
        $siswa = Siswa::first();

        WaliSiswa::create([
            'user_id' => $userWali->id,
            'nama' => 'Orang Tua Andi',
            'siswa_id' => $siswa->id
        ]);
    }
}
