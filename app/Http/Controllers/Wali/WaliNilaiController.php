<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\TahunAjar;
use App\Models\Mengajar;

class WaliNilaiController extends Controller
{
    private function getSiswa()
    {
        $wali = auth()->user()->waliSiswa;
        abort_if(!$wali || !$wali->siswa, 403, 'Wali belum terhubung ke siswa');
        return $wali->siswa;
    }

    // =====================
    // DAFTAR MAPEL (SEMESTER AKTIF)
    // =====================
    public function index()
    {
        $siswa = $this->getSiswa();

        $tahunAjar = tahunAjarAktif();
        $semester  = semesterAktif();

        $mengajar = Mengajar::with(['mapel','guru'])
            ->where('kelas_id', $siswa->kelas_id)
            ->where('tahun_ajar_id', $tahunAjar->id)
            ->where('semester', $semester)
            ->get();

        return view('wali.nilai.index', compact(
            'mengajar',
            'tahunAjar',
            'semester'
        ));
    }

    // =====================
    // DETAIL NILAI MAPEL
    // =====================
    public function show(Mengajar $mengajar)
    {
        $siswa = $this->getSiswa();

        $tahunAjar = tahunAjarAktif();
        $semester  = semesterAktif();

        $materi = $mengajar->materi()
            ->where('semester', $semester)
            ->get();

        $nilai = Nilai::where('siswa_id', $siswa->id)
            ->where('mengajar_id', $mengajar->id)
            ->where('tahun_ajar_id', $tahunAjar->id)
            ->where('semester', $semester)
            ->get();

        $status = $nilai->where('status','terkunci')->count() > 0
            ? 'Terkunci'
            : 'Draft';

        $rata = $nilai->count()
            ? round($nilai->avg('nilai'), 2)
            : 0;

        return view('wali.nilai.show', compact(
            'mengajar',
            'materi',
            'nilai',
            'status',
            'rata',
            'tahunAjar',
            'semester'
        ));
    }

    public function riwayat()
{
    $siswa = $this->getSiswa();

    $riwayat = Nilai::where('siswa_id',$siswa->id)
        ->select('tahun_ajar_id','semester')
        ->distinct()
        ->orderByDesc('tahun_ajar_id')
        ->get();

    return view('wali.nilai.riwayat', compact('riwayat'));
}

public function riwayatDetail($tahunAjarId, $semester)
{
    $wali = auth()->user()->waliSiswa;
    abort_if(!$wali, 403);

    $siswa = $wali->siswa;

    $nilai = Nilai::with(['mengajar.mapel', 'materi'])
        ->where('siswa_id', $siswa->id)
        ->where('tahun_ajar_id', $tahunAjarId)
        ->where('semester', $semester)
        ->get();

    // 🔑 kelompokkan PER MAPEL
    $mapel = $nilai->groupBy(fn ($n) => $n->mengajar->mapel->nama_mapel);

    $tahunAjar = TahunAjar::findOrFail($tahunAjarId);

    return view('wali.nilai.riwayat-detail', compact(
        'mapel',
        'tahunAjar',
        'semester'
    ));
}
}   