<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guru;
use App\Models\User;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $userGuru = User::where('role', 'guru')->first();

        Guru::create([
            'user_id' => $userGuru->id,
            'nip' => '000268',
            'nama' => 'Ageng Wahid, S.Kom',
            'no_hp' => '081234567890'
        ]);
    }
}
