<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Guru;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index() {
        $kelas = Kelas::with('waliKelas')->get();
        return view('admin.kelas.index', compact('kelas'));
    }

    public function create() {
        $guru = Guru::all();
        return view('admin.kelas.create', compact('guru'));
    }

    public function store(Request $r) {
        $r->validate(['nama_kelas'=>'required', 'tingkat'=>'required']);
        Kelas::create($r->only('nama_kelas','wali_kelas_id', 'tingkat'));
        return redirect()->route('kelas.index')->with('success',"Kelas {$r->nama_kelas} Berhasil Ditambahkan");
    }

    public function edit(Kelas $kelas) {
        $guru = Guru::all();
        return view('admin.kelas.edit', compact('kelas','guru'));
    }

    public function update(Request $r, Kelas $kelas) {
        $kelas->update($r->only('nama_kelas','wali_kelas_id', 'tingkat'));
        return redirect()->route('kelas.index')->with('success',"Data Kelas {$kelas->nama_kelas} Berhasil Diperbaruhi");
    }

    public function destroy(Kelas $kelas) {
        $kelas->delete();
        return back()->with('success',"Kelas {$kelas->nama_kelas} Berhasil Dihapus");
    }
}
