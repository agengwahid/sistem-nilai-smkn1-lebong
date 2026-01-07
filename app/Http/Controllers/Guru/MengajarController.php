<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Mengajar;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Mapel;

class MengajarController extends Controller
{
    public function index(Request $request)
{
    $guruId   = auth()->user()->guru->id;
    $tahunAjar = tahunAjarAktif();
    $semester  = semesterAktif();

    $query = Mengajar::with(['kelas', 'mapel', 'tahunAjar'])
        ->where('guru_id', $guruId)
        ->where('semester', $semester)
        ->where('tahun_ajar_id', $tahunAjar->id);

    // FILTER TINGKAT
    if ($request->filled('tingkat')) {
        $query->whereHas('kelas', function ($q) use ($request) {
            $q->where('tingkat', $request->tingkat);
        });
    }

    // FILTER MAPEL
    if ($request->filled('mapel')) {
        $query->where('mapel_id', $request->mapel);
    }

    $mengajar = $query->get();

    // MAPEL FILTER (HANYA MAPEL AKTIF DI SEMESTER INI)
    $mapel = Mapel::whereIn(
        'id',
        Mengajar::where('guru_id', $guruId)
            ->where('tahun_ajar_id', $tahunAjar->id)
            ->where('semester', $semester)
            ->pluck('mapel_id')
            ->unique()
    )->get();

    return view('guru.mengajar.index', compact(
        'mengajar',
        'mapel',
        'tahunAjar',
        'semester'
    ));
}

    public function show(Mengajar $mengajar)
    {
        abort_if(
            $mengajar->semester !== semesterAktif(),
            403,
            'Bukan semester aktif'
        );

        // keamanan: guru hanya boleh buka kelasnya
        if ($mengajar->guru_id !== auth()->user()->guru->id) {
        abort(403);
        }

        // ambil materi berdasarkan mengajar
        $materi = $mengajar->materi()
            ->where('semester', semesterAktif())
            ->orderBy('created_at')
            ->get();

        // ambil siswa di kelas tersebut
        $tahunAjar = tahunAjarAktif();

        $siswa = \App\Models\Siswa::whereHas('riwayatKelas', function ($q) use ($mengajar, $tahunAjar) {
            $q->where('kelas_id', $mengajar->kelas_id)
            ->where('tahun_ajar_id', $tahunAjar->id);
        })->get();

        return view('guru.mengajar.show', compact(
            'mengajar',
            'materi',
            'siswa'
        ));
    }

    private function authorizeMengajar(Mengajar $mengajar)
    {
        if ($mengajar->guru_id !== Auth::user()->guru->id) {
            abort(403);
        }
    }
}
