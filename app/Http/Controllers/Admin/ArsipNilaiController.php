<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use Illuminate\Support\Facades\DB;
use App\Models\Kelas;
use App\Models\TahunAjar;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ArsipNilaiController extends Controller
{
    // 🔹 HALAMAN REKAP
    public function index(Request $request)
    {
        $arsip = DB::table('nilai')
            ->join('mengajar', 'nilai.mengajar_id', '=', 'mengajar.id')
            ->join('kelas', 'mengajar.kelas_id', '=', 'kelas.id')
            ->join('mapel', 'mengajar.mapel_id', '=', 'mapel.id')
            ->join('tahun_ajar', 'nilai.tahun_ajar_id', '=', 'tahun_ajar.id')
            ->select(
                'kelas.id as kelas_id',
                'kelas.nama_kelas',
                'mapel.nama_mapel',
                'tahun_ajar.id as tahun_ajar_id',
                'tahun_ajar.tahun',
                'nilai.semester',
                DB::raw('AVG(nilai.nilai) as rata_rata'),
                DB::raw('COUNT(DISTINCT nilai.siswa_id) as jumlah_siswa')
            )
            ->groupBy(
                'kelas.id',
                'kelas.nama_kelas',
                'mapel.nama_mapel',
                'tahun_ajar.id',
                'tahun_ajar.tahun',
                'nilai.semester'
            )
            ->orderBy('tahun_ajar.tahun', 'desc')
            ->get();

        return view('admin.arsip.index', compact('arsip'));
    }

    /**
     * HALAMAN DETAIL ARSIP NILAI (RESMI)
     */
    public function detail(Request $request)
{
    $kelas_id = $request->kelas_id;
    $tahun_ajar_id = $request->tahun_ajar_id;
    $semester = $request->semester;

    // 🔹 Info kelas & tahun ajar
    $kelas = Kelas::findOrFail($kelas_id);
    $tahunAjar = TahunAjar::findOrFail($tahun_ajar_id);

    // 🔹 Ambil nilai mentah (QUERY KAMU, SUDAH BENAR)
    $nilai = DB::table('nilai')
        ->join('siswa', 'nilai.siswa_id', '=', 'siswa.id')
        ->join('mengajar', 'nilai.mengajar_id', '=', 'mengajar.id')
        ->join('mapel', 'mengajar.mapel_id', '=', 'mapel.id')
        ->select(
            'siswa.id as siswa_id',
            'siswa.nama as nama_siswa',
            'nilai.jenis_nilai',
            'nilai.nilai'
        )
        ->where('mengajar.kelas_id', $kelas_id)
        ->where('nilai.tahun_ajar_id', $tahun_ajar_id)
        ->where('nilai.semester', $semester)
        ->orderBy('siswa.nama')
        ->get();

    // 🔹 BENTUK REKAP PER SISWA (INI YANG KURANG)
    $rekap = [];

    foreach ($nilai as $n) {
        $id = $n->siswa_id;

        if (!isset($rekap[$id])) {
            $rekap[$id] = [
                'nama_siswa' => $n->nama_siswa,
                'tugas' => null,
                'uh' => null,
                'uts' => null,
                'uas' => null,
                'rata_rata' => 0,
                'total' => 0,
                'jumlah' => 0,
            ];
        }

        $rekap[$id][strtolower($n->jenis_nilai)] = $n->nilai;
        $rekap[$id]['total'] += $n->nilai;
        $rekap[$id]['jumlah']++;
    }

    // 🔹 HITUNG RATA-RATA
    foreach ($rekap as &$r) {
        $r['rata_rata'] = $r['jumlah'] > 0
            ? $r['total'] / $r['jumlah']
            : 0;
    }

    return view('admin.arsip.detail', [
        'rekap' => $rekap, // ⬅️ INI YANG DIPAKAI VIEW
        'kelas_id' => $kelas_id,
        'kelas_nama' => $kelas->nama_kelas,
        'tahun_ajar_id' => $tahun_ajar_id,
        'tahun_ajar_nama' => $tahunAjar->tahun,
        'semester' => $semester,
    ]);
}

    public function exportPdf($kelas, $tahun, $semester)
{
    $nilai = DB::table('nilai')
        ->join('siswa', 'nilai.siswa_id', '=', 'siswa.id')
        ->join('mengajar', 'nilai.mengajar_id', '=', 'mengajar.id')
        ->join('mapel', 'mengajar.mapel_id', '=', 'mapel.id')
        ->join('kelas', 'mengajar.kelas_id', '=', 'kelas.id')
        ->join('tahun_ajar', 'nilai.tahun_ajar_id', '=', 'tahun_ajar.id')
        ->select(
            'siswa.nama as nama_siswa',
            'kelas.nama_kelas',
            'mapel.nama_mapel',
            'nilai.jenis_nilai',
            'nilai.nilai',
            'tahun_ajar.tahun'
        )
        ->where('mengajar.kelas_id', $kelas)
        ->where('nilai.tahun_ajar_id', $tahun)
        ->where('nilai.semester', $semester)
        ->orderBy('siswa.nama')
        ->get();

    $pdf = Pdf::loadView('admin.arsip.pdf', [
        'nilai' => $nilai,
        'semester' => $semester
    ])->setPaper('A4', 'portrait');

    return $pdf->download('arsip-nilai-'.$semester.'.pdf');
}

public function exportCsv($kelas, $tahun, $semester)
{
    $nilai = DB::table('nilai')
        ->join('siswa', 'nilai.siswa_id', '=', 'siswa.id')
        ->join('mengajar', 'nilai.mengajar_id', '=', 'mengajar.id')
        ->join('mapel', 'mengajar.mapel_id', '=', 'mapel.id')
        ->join('kelas', 'mengajar.kelas_id', '=', 'kelas.id')
        ->select(
            'siswa.nama as nama_siswa',
            'kelas.nama_kelas',
            'mapel.nama_mapel',
            'nilai.jenis_nilai',
            'nilai.nilai'
        )
        ->where('mengajar.kelas_id', $kelas)
        ->where('nilai.tahun_ajar_id', $tahun)
        ->where('nilai.semester', $semester)
        ->orderBy('siswa.nama')
        ->get();

    $filename = "arsip-nilai-$semester.csv";
    $headers = [
        "Content-Type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
    ];

    $callback = function() use ($nilai) {
        $file = fopen('php://output', 'w');
        fputcsv($file, [
            'Nama Siswa', 'Kelas', 'Mapel', 'Jenis Nilai', 'Nilai'
        ]);

        foreach ($nilai as $n) {
            fputcsv($file, [
                $n->nama_siswa,
                $n->nama_kelas,
                $n->nama_mapel,
                strtoupper($n->jenis_nilai),
                $n->nilai
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}

}