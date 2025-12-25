<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mapel;

class MapelSeeder extends Seeder
{
    public function run(): void
    {
        Mapel::insert([
            [
                'nama_mapel' => 'Pemrograman Web',
                'kkm' => 75
            ],
            [
                'nama_mapel' => 'Basis Data',
                'kkm' => 75
            ]
        ]);
    }
}
