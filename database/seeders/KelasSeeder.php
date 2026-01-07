<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\Guru;

class KelasSeeder extends Seeder
{
    public function run()
    {
    Kelas::insert([
        ['nama_kelas' => 'X RPL 1', 'tingkat' => 'X'],
        ['nama_kelas' => 'XI RPL', 'tingkat' => 'XI'],
        ['nama_kelas' => 'XII RPL', 'tingkat' => 'XII'],
    ]);
    }
}
