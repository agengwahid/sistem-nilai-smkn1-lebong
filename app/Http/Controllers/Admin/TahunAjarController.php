<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjar;
use Illuminate\Http\Request;

class TahunAjarController extends Controller
{
    public function index()
    {
        $tahunAjar = TahunAjar::orderBy('tahun','desc')->get();
        return view('admin.tahun-ajar.index', compact('tahunAjar'));
    }

    public function create()
    {
        return view('admin.tahun-ajar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun'    => 'required|unique:tahun_ajar,tahun',
            'semester_aktif' => 'required|in:ganjil,genap'
        ]);

        TahunAjar::create([
            'tahun'    => $request->tahun,
            'semester_aktif' => $request->semester_aktif,
            'aktif'    => 0
        ]);

        return redirect()
            ->route('admin.tahun-ajar.index')
            ->with('success','Tahun ajar berhasil ditambahkan');
    }

    public function edit($id)
    {
        $tahunAjar = TahunAjar::findOrFail($id);
        return view('admin.tahun-ajar.edit', compact('tahunAjar'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'tahun' => 'required',
        'semester_aktif' => 'required|in:ganjil,genap',
    ]);

    TahunAjar::findOrFail($id)->update([
        'tahun' => $request->tahun,
        'semester_aktif' => $request->semester_aktif,
    ]);

    return redirect()
        ->route('admin.tahun-ajar.index')
        ->with('success', 'Tahun ajar berhasil diperbarui');
}

    /**
     * SET AKTIF (NONAKTIFKAN YANG LAIN)
     */
    public function setAktif($id)
{
    // nonaktifkan semua
    TahunAjar::where('aktif', 1)->update(['aktif' => 0]);

    // aktifkan yang dipilih
    TahunAjar::where('id', $id)->update(['aktif' => 1]);

    return back()->with('success','Tahun ajar aktif berhasil diubah');
}


    public function destroy(TahunAjar $tahunAjar)
    {
        if ($tahunAjar->aktif) {
            return back()->with('error','Tahun ajar aktif tidak boleh dihapus');
        }

        $tahunAjar->delete();
        return back()->with('success','Tahun ajar dihapus');
    }
}
