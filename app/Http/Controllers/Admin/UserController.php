<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function resetPassword(User $user)
    {
        $defaultPassword = 'password123';

        $user->update([
            'password' => Hash::make($defaultPassword),
        ]);

        return back()->with(
            'success',
            "Password {$user->nama} Berhasil Direset"
        );
    }
}
