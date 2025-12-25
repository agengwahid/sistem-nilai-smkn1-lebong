<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Mengajar;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Nilai;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapNilaiExport;
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;

class RekapController extends Controller
{
    public function rekapKelas(Mengajar $mengajar)
{
    abort_if(
        $mengajar->guru_id !== auth()->user()->guru->id,
        403
    );

    $materi = $mengajar->materi;
    $siswa  = $mengajar->kelas->siswa;

    // Ambil semua nilai
    $nilai = \App\Models\Nilai::where('mengajar_id', $mengajar->id)
        ->get()
        ->groupBy('siswa_id');

    // Hitung rata-rata & grade
    $rekap = [];

    foreach ($siswa as $s) {
        $total = 0;
        $count = 0;

        if (isset($nilai[$s->id])) {
            foreach ($nilai[$s->id] as $n) {
                $total += $n->nilai ?? 0;
                $count++;
            }
        }

        $rata = $count > 0 ? round($total / $count, 2) : 0;

        // Grade
        $grade = match (true) {
            $rata >= 85 => 'A',
            $rata >= 70 => 'B',
            $rata >= 55 => 'C',
            $rata >= 40 => 'D',
            default     => 'E',
        };

        $rekap[$s->id] = [
            'rata'  => $rata,
            'grade' => $grade,
        ];
    }

    return view('guru.rekap.kelas', compact(
        'mengajar',
        'materi',
        'siswa',
        'nilai',
        'rekap'
    ));
}

public function exportPdf(Mengajar $mengajar)
{
    abort_if($mengajar->guru_id !== auth()->user()->guru->id, 403);

    $materi = $mengajar->materi;
    $siswa  = $mengajar->kelas->siswa;

    $nilai = Nilai::where('mengajar_id', $mengajar->id)
        ->get()
        ->groupBy('siswa_id');

    // hitung rata-rata & grade
    $rekap = [];
    foreach ($siswa as $s) {
        $total = 0;
        $count = 0;

        if (isset($nilai[$s->id])) {
            foreach ($nilai[$s->id] as $n) {
                $total += $n->nilai ?? 0;
                $count++;
            }
        }

        $rata = $count ? round($total / $count, 2) : 0;

        $grade = match (true) {
            $rata >= 85 => 'A',
            $rata >= 70 => 'B',
            $rata >= 55 => 'C',
            $rata >= 40 => 'D',
            default     => 'E',
        };

        $rekap[$s->id] = compact('rata','grade');
    }

    $pdf = Pdf::loadView('guru.rekap.export-pdf', compact(
        'mengajar','materi','siswa','nilai','rekap'
    ))->setPaper('A4', 'landscape');

    return $pdf->download('rekap-nilai-'.$mengajar->kelas->nama_kelas.'.pdf');
}

public function exportCsv(Mengajar $mengajar)
{
    abort_if($mengajar->guru_id !== auth()->user()->guru->id, 403);

    $materi = $mengajar->materi;
    $siswa  = $mengajar->kelas->siswa;
    $nilai  = \App\Models\Nilai::where('mengajar_id', $mengajar->id)
                ->get()->groupBy('siswa_id');

    $filename = 'rekap-nilai-'.$mengajar->kelas->nama_kelas.'.csv';

    $headers = [
        "Content-Type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename"
    ];

    $callback = function () use ($materi, $siswa, $nilai) {
        $file = fopen('php://output', 'w');

        // HEADER
        $header = ['Nama'];
        foreach ($materi as $m) {
            $header[] = $m->judul.' (T)';
            $header[] = $m->judul.' (UH)';
        }
        $header[] = 'UTS';
        $header[] = 'UAS';
        $header[] = 'Rata-rata';
        $header[] = 'Grade';

        fputcsv($file, $header);

        // DATA
        foreach ($siswa as $s) {
            $row = [$s->nama];
            $total = 0;
            $count = 0;

            foreach ($materi as $m) {
                $tugas = $nilai[$s->id]
                    ->where('materi_id',$m->id)
                    ->where('jenis_nilai','tugas')
                    ->first()->nilai ?? 0;

                $uh = $nilai[$s->id]
                    ->where('materi_id',$m->id)
                    ->where('jenis_nilai','uh')
                    ->first()->nilai ?? 0;

                $row[] = $tugas;
                $row[] = $uh;

                $total += $tugas + $uh;
                $count += 2;
            }

            $uts = $nilai[$s->id]->where('jenis_nilai','uts')->first()->nilai ?? 0;
            $uas = $nilai[$s->id]->where('jenis_nilai','uas')->first()->nilai ?? 0;

            $total += $uts + $uas;
            $count += 2;

            $rata = $count ? round($total / $count, 2) : 0;

            $grade = match (true) {
                $rata >= 85 => 'A',
                $rata >= 70 => 'B',
                $rata >= 55 => 'C',
                $rata >= 40 => 'D',
                default => 'E'
            };

            $row[] = $uts;
            $row[] = $uas;
            $row[] = $rata;
            $row[] = $grade;

            fputcsv($file, $row);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}
