<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\TahunAjar;

class WaliDashboardController extends Controller
{
    public function index()
    {
        $wali  = auth()->user()->waliSiswa;
        $siswa = $wali->siswa;

        // Tahun ajar & semester aktif
        $tahunAjar = tahunAjarAktif();
        $semester  = semesterAktif();

        /**
         * ===============================
         * GRAFIK RATA-RATA NILAI (AMAN)
         * ===============================
         * - TANPA JOIN
         * - TIDAK LOOP
         * - AGREGASI BERSIH
         */
        $grafik = Nilai::where('siswa_id', $siswa->id)
            ->selectRaw('tahun_ajar_id, semester, AVG(nilai) as rata')
            ->groupBy('tahun_ajar_id', 'semester')
            ->orderBy('tahun_ajar_id')
            ->get()
            ->mapWithKeys(function ($item) {
                $tahun = TahunAjar::find($item->tahun_ajar_id)->tahun ?? '-';
                $label = $tahun . ' - ' . ucfirst($item->semester);

                return [$label => round($item->rata, 2)];
            });

        return view('wali.dashboard', compact(
            'siswa',
            'grafik',
            'tahunAjar',
            'semester'
        ));
    }
}
