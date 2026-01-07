<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    public function index() {
        $siswa = Siswa::with('kelas')->get();
        return view('admin.siswa.index', compact('siswa'));
    }

    public function create() {
        $kelas = Kelas::all();
        return view('admin.siswa.create', compact('kelas'));
    }

    public function store(Request $r) {
        $r->validate(['nis'=>'required|unique:siswa','nama'=>'required']);
        $user = User::create([
            'username'=>$r->nis,
            'nama'=>$r->nama,
            'password'=>Hash::make('siswa123'),
            'role'=>'siswa'
        ]);
        Siswa::create([
            'user_id'=>$user->id,
            'nis'=>$r->nis,
            'nama'=>$r->nama,
            'kelas_id'=>$r->kelas_id
        ]);
        return redirect()->route('siswa.index')->with('success',"Siswa {$user->nama} Berhasil Ditambahkan");
    }

    public function edit(Siswa $siswa) {
        $kelas = Kelas::all();
        return view('admin.siswa.edit', compact('siswa','kelas'));
    }

    public function update(Request $r, Siswa $siswa) {
        $siswa->update($r->only('nama','kelas_id'));
        return redirect()->route('siswa.index')->with('success',"Data Siswa {$siswa->nama} Berhasil Diperbaruhi");
    }

    public function destroy(Siswa $siswa) {
        $siswa->user->delete();
        return back()->with('success',"Siswa {$siswa->nama} dihapus");
    }
}
