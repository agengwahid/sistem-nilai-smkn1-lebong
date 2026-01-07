<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $layout = $this->layoutByRole($user->role);

        return view('profil.index', compact('user','layout'));
    }

    public function editPassword()
    {
        $user = Auth::user();
        $layout = $this->layoutByRole($user->role);

        return view('profil.ganti-password', compact('layout'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->with('error', 'Password lama salah');
        }

        $user->update([
            'password' => Hash::make($request->password_baru)
        ]);

        return redirect('/profil')->with('success', 'Password berhasil diperbarui');
    }

    private function layoutByRole($role)
    {
    return match ($role) {
        'admin' => 'admin.layout',
        'guru'  => 'guru.layout',
        'siswa' => 'siswa.layout',
        'wali_siswa' => 'wali.layout',
    };
    }
}
