<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mengajar;
use App\Models\Guru;
use App\Models\Mapel;
use App\Models\Kelas;
use App\Models\TahunAjar;

class MengajarSeeder extends Seeder
{
    public function run(): void
    {
        Mengajar::create([
            'guru_id' => Guru::first()->id,
            'mapel_id' => Mapel::first()->id,
            'kelas_id' => Kelas::first()->id,
            'tahun_ajar_id' => TahunAjar::first()->id
        ]);
    }
}
