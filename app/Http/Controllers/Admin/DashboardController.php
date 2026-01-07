<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;

class DashboardController extends Controller
{
    public function index()
    {
        $tahunAjar = tahunAjarAktif();
        $semester  = semesterAktif();

        // Query nilai sesuai tahun ajar & semester aktif
        $nilaiQuery = Nilai::where('tahun_ajar_id', $tahunAjar->id)
            ->where('semester', $semester);

        return view('admin.dashboard', [

            // Statistik utama
            'totalGuru'  => Guru::count(),
            'totalSiswa' => Siswa::count(),
            'totalKelas' => Kelas::count(),
            'totalMapel' => Mapel::count(),

            // Statistik akademik (AKTIF)
            'rataRataNilai'  => $nilaiQuery->avg('nilai') ?? 0,
            'nilaiTertinggi'=> $nilaiQuery->max('nilai') ?? 0,
            'nilaiTerendah' => $nilaiQuery->min('nilai') ?? 0,
            'totalNilai'    => $nilaiQuery->count(),

            // Tahun ajar & semester
            'tahunAjar' => $tahunAjar,
            'semester'  => $semester
        ]);
    }
}
