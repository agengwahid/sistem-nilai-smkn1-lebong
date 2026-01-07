<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;

class WaliKelasController extends Controller
{
    public function detail(Kelas $kelas)
    {
        // keamanan
        abort_if(
            auth()->user()->guru->id !== $kelas->wali_kelas_id,
            403
        );

        $tahunAjar = tahunAjarAktif();
        $semester  = semesterAktif();

        $siswa = Siswa::where('kelas_id', $kelas->id)->get();

        return view('guru.wali.detail', compact(
            'kelas',
            'tahunAjar',
            'semester',
            'siswa'
        ));
    }

    public function rekap(Kelas $kelas)
    {
        abort_if(
            auth()->user()->guru->id !== $kelas->wali_kelas_id,
            403
        );

        return view('guru.wali.rekap', compact('kelas'));
    }
}
