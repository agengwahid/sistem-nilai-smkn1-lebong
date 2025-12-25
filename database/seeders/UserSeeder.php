<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        // GURU
        User::create([
            'username' => '000268', // NIP
            'password' => Hash::make('guru123'),
            'role' => 'guru'
        ]);

        // SISWA
        User::create([
            'username' => '000001', // NIS
            'password' => Hash::make('siswa123'),
            'role' => 'siswa'
        ]);

        // WALI SISWA
        User::create([
            'username' => 'wali001',
            'password' => Hash::make('wali123'),
            'role' => 'wali_siswa'
        ]);
    }
}
