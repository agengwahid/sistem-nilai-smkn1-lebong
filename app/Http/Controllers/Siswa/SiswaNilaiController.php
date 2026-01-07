<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\TahunAjar;
use App\Models\Mengajar;
use App\Models\Nilai;

class SiswaNilaiController extends Controller
{
    public function index()
    {
        $siswa = auth()->user()->siswa;

        $tahunAjar = tahunAjarAktif();
        $semester  = semesterAktif();

        // ambil mapel yang diikuti siswa (berdasarkan kelas)
        $mengajar = \App\Models\Mengajar::with('mapel')
            ->where('kelas_id', $siswa->kelas_id)
            ->where('tahun_ajar_id', $tahunAjar->id)
            ->where('semester', $semester)
            ->get();

        return view('siswa.nilai.index', compact(
            'mengajar',
            'tahunAjar',
            'semester'
        ));
    }

    public function show(Mengajar $mengajar)
{
    $siswa = auth()->user()->siswa;

    $semester  = semesterAktif();
    $tahunAjar = tahunAjarAktif();

    // 🔹 ambil semua materi mapel ini (semester aktif)
    $materi = $mengajar->materi()
        ->where('semester', $semester)
        ->get();

    // 🔹 ambil semua nilai siswa (REALTIME)
    $nilai = Nilai::where('siswa_id', $siswa->id)
        ->where('mengajar_id', $mengajar->id)
        ->where('semester', $semester)
        ->where('tahun_ajar_id', $tahunAjar->id)
        ->get();

    // 🔹 status nilai (jika ada yang terkunci)
    $status = $nilai->where('status','terkunci')->count() > 0
        ? 'Terkunci'
        : 'Draft';

    // 🔹 rata-rata
    $rata = $nilai->count()
        ? round($nilai->avg('nilai'), 2)
        : 0;

    return view('siswa.nilai.show', compact(
        'mengajar',
        'materi',     // ✅ SEKARANG SUDAH ADA
        'nilai',
        'status',
        'rata',
        'semester',
        'tahunAjar'
    ));
}

public function riwayat()
{
    $siswa = auth()->user()->siswa;

    $aktifTahun = tahunAjarAktif()->id;
    $aktifSemester = semesterAktif();

    // ambil kombinasi tahun ajar & semester selain aktif
    $riwayat = Nilai::where('siswa_id', $siswa->id)
        ->where(function ($q) use ($aktifTahun, $aktifSemester) {
            $q->where('tahun_ajar_id','!=',$aktifTahun)
              ->orWhere('semester','!=',$aktifSemester);
        })
        ->with('tahunAjar')
        ->select('tahun_ajar_id','semester')
        ->distinct()
        ->orderByDesc('tahun_ajar_id')
        ->get();

    return view('siswa.nilai.riwayat', compact('riwayat'));
}

public function riwayatDetail($tahunAjarId, $semester)
{
    $siswa = auth()->user()->siswa;

    $tahunAjar = TahunAjar::findOrFail($tahunAjarId);

    // Ambil semua nilai siswa
    $nilai = Nilai::where('siswa_id', $siswa->id)
        ->where('tahun_ajar_id', $tahunAjarId)
        ->where('semester', $semester)
        ->with(['materi', 'mengajar.mapel'])
        ->get();

    // 🔑 KELOMPOKKAN PER MAPEL
    $mapelGroup = $nilai->groupBy(fn ($n) => $n->mengajar->mapel->nama_mapel);

    return view('siswa.nilai.riwayat-detail', compact(
        'mapelGroup',
        'semester',
        'tahunAjar'
    ));
}

}
