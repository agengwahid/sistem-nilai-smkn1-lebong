<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Mengajar;
use App\Models\Nilai;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;

class RekapController extends Controller
{
    /**
     * =====================
     * REKAP NILAI KELAS
     * =====================
     */
    public function rekapKelas(Mengajar $mengajar)
    {
        abort_if(
            $mengajar->guru_id !== auth()->user()->guru->id,
            403
        );

        $semester = semesterAktif(); // 🔑 KUNCI UTAMA

        $materi = $mengajar->materi
            ->where('semester', $semester);

        $tahunAjar = tahunAjarAktif();

        $siswa = Siswa::where('kelas_id', $mengajar->kelas_id)->get();

        // NILAI SESUAI SEMESTER AKTIF
        $nilai = Nilai::where('mengajar_id', $mengajar->id)
            ->where('semester', semesterAktif())
            ->where('tahun_ajar_id', tahunAjarAktif()->id)
            ->get()
            ->groupBy('siswa_id');

        // HITUNG RATA-RATA & GRADE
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
            'rekap',
            'semester'
        ));
    }

    /**
     * =====================
     * EXPORT PDF
     * =====================
     */
    public function exportPdf(Mengajar $mengajar)
    {
        abort_if($mengajar->guru_id !== auth()->user()->guru->id, 403);

        $semester = semesterAktif();

        $materi = $mengajar->materi
            ->where('semester', $semester);

        $tahunAjar = tahunAjarAktif();

        $siswa = Siswa::where('kelas_id', $mengajar->kelas_id)->get();

        $nilai = Nilai::where('mengajar_id', $mengajar->id)
            ->where('semester', semesterAktif())
            ->where('tahun_ajar_id', tahunAjarAktif()->id)
            ->get()
            ->groupBy('siswa_id');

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
            'mengajar',
            'materi',
            'siswa',
            'nilai',
            'rekap',
            'semester'
        ))->setPaper('A4', 'landscape');

        return $pdf->download(
            'rekap-nilai-'.$mengajar->kelas->nama_kelas.'-'.$semester.'.pdf'
        );
    }

    /**
     * =====================
     * EXPORT CSV
     * =====================
     */
    public function exportCsv(Mengajar $mengajar)
    {
        abort_if($mengajar->guru_id !== auth()->user()->guru->id, 403);

        $semester = semesterAktif();

        $materi = $mengajar->materi
            ->where('semester', $semester);
            
        $tahunAjar = tahunAjarAktif();

        $siswa = Siswa::where('kelas_id', $mengajar->kelas_id)->get();

        $nilai = Nilai::where('mengajar_id', $mengajar->id)
            ->where('semester', semesterAktif())
            ->where('tahun_ajar_id', tahunAjarAktif()->id)
            ->get()
            ->groupBy('siswa_id');

        $filename = 'rekap-nilai-'.$mengajar->kelas->nama_kelas.'-'.$semester.'.csv';

        $headers = [
            "Content-Type"        => "text/csv",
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
                $row   = [$s->nama];
                $total = 0;
                $count = 0;

                foreach ($materi as $m) {
                    $dataNilai = $nilai[$s->id] ?? collect();
                    $tugas = optional(
                        $dataNilai->where('materi_id',$m->id)
                                ->where('jenis_nilai','tugas')
                                ->first()
                    )->nilai ?? 0;

                    $uh = optional(
                        $dataNilai->where('materi_id',$m->id)
                                ->where('jenis_nilai','uh')
                                ->first()
                    )->nilai ?? 0;

                    $row[] = $tugas;
                    $row[] = $uh;

                    $total += $tugas + $uh;
                    $count += 2;
                }

                $uts = optional(
                    $dataNilai->where('jenis_nilai','uts')->first()
                )->nilai ?? 0;

                $uas = optional(
                    $dataNilai->where('jenis_nilai','uas')->first()
                )->nilai ?? 0;

                $total += $uts + $uas;
                $count += 2;

                $rata = $count ? round($total / $count, 2) : 0;

                $grade = match (true) {
                    $rata >= 85 => 'A',
                    $rata >= 70 => 'B',
                    $rata >= 55 => 'C',
                    $rata >= 40 => 'D',
                    default     => 'E'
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
