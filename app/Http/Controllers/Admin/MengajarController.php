<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mengajar;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\TahunAjar;
use App\Models\Nilai;
use Illuminate\Http\Request;

class MengajarController extends Controller
{
    public function index()
    {
        $mengajar = Mengajar::with(['guru','kelas','mapel','tahunAjar'])->get();
        return view('admin.mengajar.index', compact('mengajar'));
    }

    public function create()
    {
        return view('admin.mengajar.create', [
            'guru' => Guru::all(),
            'kelas' => Kelas::all(),
            'mapel' => Mapel::all(),
            'tahun' => TahunAjar::where('aktif',1)->first()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'guru_id' => 'required',
            'kelas_id' => 'required',
            'mapel_id' => 'required',
            'tahun_ajar_id' => 'required',
        ]);

        Mengajar::create([
        'guru_id' => $request->guru_id,
        'kelas_id' => $request->kelas_id,
        'mapel_id' => $request->mapel_id,
        'tahun_ajar_id' => $request->tahun_ajar_id,
        'semester' => semesterAktif(), // 🔑 INI KUNCINYA
        ]);

        return redirect()->route('mengajar.index')
            ->with('success','Guru berhasil ditetapkan mengajar');
    }

    public function destroy(Mengajar $mengajar)
    {
        $mengajar->delete();
        return back()->with('success','Data mengajar dihapus');
    }

    public function bukaKunciNilai(Mengajar $mengajar)
{
    $tahunAjar = tahunAjarAktif();
    $semester  = semesterAktif();

    Nilai::where('mengajar_id', $mengajar->id)
        ->where('tahun_ajar_id', $tahunAjar->id)
        ->where('semester', $semester)
        ->update(['status' => 'draft']);

    return back()->with('success', 'Kunci nilai berhasil dibuka');
}

}
