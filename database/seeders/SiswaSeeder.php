<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;
use App\Models\User;
use App\Models\Kelas;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $userSiswa = User::where('role', 'siswa')->first();
        $kelas = Kelas::first();

        Siswa::create([
            'user_id' => $userSiswa->id,
            'nis' => '000001',
            'nama' => 'Andi Pratama',
            'kelas_id' => $kelas->id
        ]);
    }
}
