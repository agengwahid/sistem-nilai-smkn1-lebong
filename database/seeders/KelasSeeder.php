<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\Guru;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $waliKelas = Guru::first();

        Kelas::create([
            'nama_kelas' => 'X RPL 1',
            'wali_kelas_id' => $waliKelas->id
        ]);
    }
}
