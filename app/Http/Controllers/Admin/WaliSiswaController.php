<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Siswa;
use App\Models\WaliSiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class WaliSiswaController extends Controller
{
    public function index()
    {
        $wali = WaliSiswa::with('siswa')->get();
        return view('admin.wali.index', compact('wali'));
    }

    public function create()
    {
        $siswa = Siswa::doesntHave('wali')->get();
        return view('admin.wali.create', compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:users',
            'siswa_id' => 'required'
        ]);

        $user = User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password'=>Hash::make('wali123'),
            'role' => 'wali_siswa'
        ]);

        WaliSiswa::create([
            'user_id' => $user->id,
            'siswa_id' => $request->siswa_id,
            'nama' => $request->nama,
        ]);

        return redirect()->route('admin.wali-siswa.index')
            ->with('success',"Wali {$user->nama} berhasil ditambahkan");
    }

    public function edit(WaliSiswa $wali_siswa)
    {
        $siswa = Siswa::all();
        return view('admin.wali.edit', compact('wali_siswa', 'siswa'));
    }

    public function update(Request $request, WaliSiswa $wali_siswa)
    {
        $request->validate([
            'nama' => 'required',
            'siswa_id' => 'required'
        ]);

        $wali_siswa->update([
            'nama' => $request->nama,
            'siswa_id' => $request->siswa_id
        ]);

        $wali_siswa->user->update([
            'name' => $request->nama
        ]);

        return redirect()->route('admin.wali-siswa.index')
            ->with('success',"Data Wali {$wali_siswa->nama} Berhasil Diperbaruhi");
    }

    public function destroy(WaliSiswa $wali_siswa)
    {
        $wali_siswa->user()->delete();
        $wali_siswa->delete();

        return back()->with('success',"Wali {$wali_siswa->nama} Berhasil Dihapus");
    }
}
