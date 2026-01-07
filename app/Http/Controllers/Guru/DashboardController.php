<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Mengajar;
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $guru = Auth::user()->guru;

        $tahunAjar = tahunAjarAktif();
        $semester  = semesterAktif();

        // Jumlah mengajar sesuai tahun ajar & semester aktif
        $totalMengajar = Mengajar::where('guru_id', $guru->id)
            ->where('tahun_ajar_id', $tahunAjar->id)
            ->where('semester', $semester)
            ->count();

        // Kelas wali (BERDASARKAN ATRIBUT KELAS)
        $kelasWali = Kelas::where('wali_kelas_id', $guru->id)->first();

        return view('guru.dashboard', compact(
            'totalMengajar',
            'kelasWali',
            'tahunAjar',
            'semester'
        ));
    }
}
