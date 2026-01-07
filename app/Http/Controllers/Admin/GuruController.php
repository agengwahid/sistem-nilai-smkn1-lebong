<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    public function index() {
        $guru = Guru::with('user')->get();
        return view('admin.guru.index', compact('guru'));
    }

    public function create() {
        return view('admin.guru.create');
    }

    public function store(Request $r) {
        $r->validate([
            'nip'=>'required|unique:guru',
            'nama'=>'required',
            'username'=>'required|unique:users',
        ]);
        $user = User::create([
            'username'=>$r->username,
            'nama'=>$r->nama,
            'password'=>Hash::make('guru123'),
            'role'=>'guru'
        ]);
        Guru::create([
            'user_id'=>$user->id,
            'nip'=>$r->nip,
            'nama'=>$r->nama,
            'no_hp'=>$r->no_hp
        ]);
        return redirect()->route('guru.index')->with('success',"Guru {$user->nama} Berhasil Ditambahkan");
    }

    public function edit(Guru $guru) {
        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $r, Guru $guru) {
        $guru->update($r->only('nama','no_hp'));
        return redirect()->route('guru.index')->with('success',"Data Guru {$guru->nama} Berhasil Diupdate");
    }

    public function destroy(Guru $guru) {
        $guru->user->delete();
        return back()->with('success',"Guru {$guru->nama} dihapus");
    }
}
