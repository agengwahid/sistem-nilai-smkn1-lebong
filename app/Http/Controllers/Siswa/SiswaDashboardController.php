<?php

namespace App\Http\Controllers\Siswa;
use App\Http\Controllers\Controller;

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Mengajar;

class SiswaDashboardController extends Controller
{
    public function index()
    {
        $siswa = auth()->user()->siswa;

        $tahunAjar = tahunAjarAktif();
        $semester  = semesterAktif();

        // total mapel yang diikuti siswa
        $totalMapel = Mengajar::where('kelas_id', $siswa->kelas_id)
            ->where('tahun_ajar_id', $tahunAjar->id)
            ->where('semester', $semester)
            ->count();

        return view('siswa.dashboard', compact(
            'siswa',
            'totalMapel',
            'tahunAjar',
            'semester'
        ));
    }
}
