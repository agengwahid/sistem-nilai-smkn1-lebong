<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TahunAjar;

class TahunAjarSeeder extends Seeder
{
    public function run(): void
    {
        TahunAjar::create([
            'tahun' => '2024/2025',
            'aktif' => true
        ]);
    }
}
