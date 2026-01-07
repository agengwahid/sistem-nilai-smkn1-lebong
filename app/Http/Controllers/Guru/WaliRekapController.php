<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Mengajar;
use App\Models\Nilai;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;

class WaliRekapController extends Controller
{
    public function rekapKelas(Kelas $kelas)
    {
        // 1. Pastikan dia wali kelas
        abort_if(
            $kelas->wali_kelas_id !== auth()->user()->guru->id,
            403
        );

        $tahunAjar = tahunAjarAktif();
        $semester  = semesterAktif();

        // 2. Ambil semua mengajar di kelas
        $mengajar = Mengajar::where('kelas_id', $kelas->id)
            ->where('tahun_ajar_id', $tahunAjar->id)
            ->get();

        // 3. CEK APAKAH SEMUA MAPEL SUDAH TERKUNCI
        foreach ($mengajar as $m) {
            $belumKunci = Nilai::where('mengajar_id', $m->id)
                ->where('tahun_ajar_id', $tahunAjar->id)
                ->where('semester', $semester)
                ->where('status', '!=', 'terkunci')
                ->exists();

            if ($belumKunci) {
                return back()->with(
                    'error',
                    'Rekap belum tersedia. Masih ada nilai guru mapel yang belum dikunci.'
                );
            }
        }

        // 4. Ambil siswa kelas
        $siswa = Siswa::where('kelas_id', $kelas->id)->get();

        // 5. Ambil semua nilai
        $nilai = Nilai::whereIn(
                'mengajar_id', $mengajar->pluck('id')
            )
            ->where('tahun_ajar_id', $tahunAjar->id)
            ->where('semester', $semester)
            ->get()
            ->groupBy('siswa_id');

        // 6. HITUNG NILAI AKHIR PER MAPEL
        $rekap = [];

        foreach ($siswa as $s) {

            $nilaiMapel = [];
            $totalAkhir = 0;
            $jumlahMapel = 0;

            foreach ($mengajar as $m) {

                $nilaiAkhirMapel = collect($nilai[$s->id] ?? [])
                    ->where('mengajar_id', $m->id)
                    ->avg('nilai');

                $nilaiAkhirMapel = round($nilaiAkhirMapel ?? 0, 2);

                $nilaiMapel[$m->mapel->nama_mapel] = $nilaiAkhirMapel;

                $totalAkhir += $nilaiAkhirMapel;
                $jumlahMapel++;
            }

            $rataAkhir = $jumlahMapel
                ? round($totalAkhir / $jumlahMapel, 2)
                : 0;

            $rekap[$s->id] = [
                'mapel' => $nilaiMapel,
                'rata'  => $rataAkhir,
                'predikat' => match(true) {
                    $rataAkhir >= 85 => 'A',
                    $rataAkhir >= 70 => 'B',
                    $rataAkhir >= 55 => 'C',
                    default          => 'D'
                }
            ];
        }

        return view('guru.wali.rekap.kelas', compact(
            'kelas',
            'siswa',
            'rekap',
            'semester',
            'tahunAjar'
        ));
    }

    public function exportPdf(Kelas $kelas)
{
    // pastikan wali kelas
    abort_if(
        $kelas->wali_kelas_id !== auth()->user()->guru->id,
        403
    );

    $tahunAjar = tahunAjarAktif();
    $semester  = semesterAktif();

    // ambil semua mengajar di kelas
    $mengajar = Mengajar::where('kelas_id', $kelas->id)
        ->where('tahun_ajar_id', $tahunAjar->id)
        ->get();

    // pastikan semua nilai sudah terkunci
    foreach ($mengajar as $m) {
        $belumKunci = Nilai::where('mengajar_id', $m->id)
            ->where('tahun_ajar_id', $tahunAjar->id)
            ->where('semester', $semester)
            ->where('status', '!=', 'terkunci')
            ->exists();

        if ($belumKunci) {
            abort(403, 'Masih ada nilai yang belum dikunci');
        }
    }

    // siswa kelas
    $siswa = Siswa::where('kelas_id', $kelas->id)->get();

    // nilai
    $nilai = Nilai::whereIn('mengajar_id', $mengajar->pluck('id'))
        ->where('tahun_ajar_id', $tahunAjar->id)
        ->where('semester', $semester)
        ->get()
        ->groupBy('siswa_id');

    // hitung rata-rata
    $rekap = [];

    foreach ($siswa as $s) {

        $nilaiMapel = [];
        $totalAkhir = 0;
        $jumlahMapel = 0;

        foreach ($mengajar as $m) {

            $nilaiAkhirMapel = collect($nilai[$s->id] ?? [])
                ->where('mengajar_id', $m->id)
                ->avg('nilai');

            $nilaiAkhirMapel = round($nilaiAkhirMapel ?? 0, 2);

            $nilaiMapel[$m->mapel->nama_mapel] = $nilaiAkhirMapel;

            $totalAkhir += $nilaiAkhirMapel;
            $jumlahMapel++;
        }

        $rataAkhir = $jumlahMapel
            ? round($totalAkhir / $jumlahMapel, 2)
            : 0;

        $rekap[$s->id] = [
            'mapel' => $nilaiMapel,
            'rata'  => $rataAkhir,
            'predikat' => match(true) {
                $rataAkhir >= 85 => 'A',
                $rataAkhir >= 70 => 'B',
                $rataAkhir >= 55 => 'C',
                default          => 'D'
            }
        ];
    }

    $pdf = Pdf::loadView('guru.wali.rekap.export-pdf', compact(
        'kelas',
        'siswa',
        'rekap',
        'tahunAjar',
        'semester'
    ))->setPaper('A4', 'portrait');

    return $pdf->download(
        'rekap-nilai-'.$kelas->nama_kelas.'-'.$semester.'.pdf'
    );
}

    public function exportCsv(Kelas $kelas)
    {
        // 1. Pastikan dia wali kelas
        abort_if(
            $kelas->wali_kelas_id !== auth()->user()->guru->id,
            403
        );

        $tahunAjar = tahunAjarAktif();
        $semester  = semesterAktif();

        // 2. Ambil semua mengajar di kelas
        $mengajar = Mengajar::where('kelas_id', $kelas->id)
            ->where('tahun_ajar_id', $tahunAjar->id)
            ->get();

        // 3. Ambil siswa kelas
        $siswa = Siswa::where('kelas_id', $kelas->id)->get();

        // 4. Ambil semua nilai
        $nilai = Nilai::whereIn(
                'mengajar_id', $mengajar->pluck('id')
            )
            ->where('tahun_ajar_id', $tahunAjar->id)
            ->where('semester', $semester)
            ->get()
            ->groupBy('siswa_id');

        // 5. Hitung nilai akhir
        $rekap = [];

        foreach ($siswa as $s) {
            $total = 0;
            $count = 0;

            foreach ($nilai[$s->id] ?? [] as $n) {
                $total += $n->nilai;
                $count++;
            }

            $rata = $count ? round($total / $count, 2) : 0;

            $rekap[$s->id] = [
                'rata' => $rata,
                'predikat' => match(true) {
                    $rata >= 85 => 'A',
                    $rata >= 70 => 'B',
                    $rata >= 55 => 'C',
                    default     => 'D'
                }
            ];
        }

        return view('guru.wali.rekap.kelas_csv', compact(
            'kelas',
            'siswa',
            'rekap',
            'semester',
            'tahunAjar'
        ));
    }
}