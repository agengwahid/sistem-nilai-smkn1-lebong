<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function index() {
        $mapel = Mapel::all();
        return view('admin.mapel.index', compact('mapel'));
    }

    public function create() {
        return view('admin.mapel.create');
    }

    public function store(Request $r) {
        $r->validate(['nama_mapel'=>'required','kkm'=>'required|numeric']);
        Mapel::create($r->all());
        return redirect()->route('mapel.index')->with('success',"Mapel {$r->nama_mapel} Berhasil Ditambahkan");
    }

    public function edit(Mapel $mapel) {
        return view('admin.mapel.edit', compact('mapel'));
    }

    public function update(Request $r, Mapel $mapel) {
        $mapel->update($r->all());
        return redirect()->route('mapel.index')->with('success',"Mapel {$mapel->nama_mapel} Berhasil Diperbaruhi");
    }

    public function destroy(Mapel $mapel) {
        $mapel->delete();
        return back()->with('success',"Mapel {$mapel->nama_mapel} Berhasil Dihapus");
    }
}
