<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Mengajar;
use App\Models\Materi;
use App\Models\Siswa;
use App\Models\Nilai;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    /**
     * =========================
     * FORM NILAI PER MATERI
     * (TUGAS & UH)
     * =========================
     */
    public function materi(Materi $materi)
    {
        $mengajar = $materi->mengajar;

        // keamanan: guru hanya boleh akses kelasnya
        abort_if($mengajar->guru_id !== auth()->user()->guru->id, 403);

        $siswa = Siswa::where('kelas_id', $mengajar->kelas_id)->get();

        return view('guru.nilai.materi', compact('materi', 'mengajar', 'siswa'));
    }

    /**
     * =========================
     * SIMPAN NILAI MATERI
     * (TUGAS & UH)
     * =========================
     */
    public function storeMateri(Request $request, Materi $materi)
{
    $mengajar = $materi->mengajar;

    abort_if($mengajar->guru_id != auth()->user()->guru->id, 403);

    $tugas = $request->input('tugas', []);
    $uh    = $request->input('uh', []);

    foreach ($tugas as $siswaId => $nilaiTugas) {

        // simpan nilai TUGAS
        if ($nilaiTugas !== null) {
            Nilai::updateOrCreate(
                [
                    'siswa_id' => $siswaId,
                    'mengajar_id' => $mengajar->id,
                    'materi_id' => $materi->id,
                    'jenis_nilai' => 'tugas',
                ],
                [
                    'nilai' => $nilaiTugas
                ]
            );
        }

        // simpan nilai UH
        if (isset($uh[$siswaId])) {
            Nilai::updateOrCreate(
                [
                    'siswa_id' => $siswaId,
                    'mengajar_id' => $mengajar->id,
                    'materi_id' => $materi->id,
                    'jenis_nilai' => 'uh',
                ],
                [
                    'nilai' => $uh[$siswaId]
                ]
            );
        }
    }

    return redirect()
        ->route('guru.mengajar.show', $mengajar->id)
        ->with('ok', 'Nilai materi berhasil disimpan');
}

    /**
     * =========================
     * SIMPAN NILAI UTS & UAS
     * =========================
     */
    public function storeAkhir(Request $request, Mengajar $mengajar)
    {
        abort_if($mengajar->guru_id !== auth()->user()->guru->id, 403);

        foreach ($request->uts as $siswaId => $nilaiUts) {
            Nilai::updateOrCreate(
                [
                    'siswa_id'   => $siswaId,
                    'mengajar_id'=> $mengajar->id,
                    'materi_id'  => null,
                    'jenis_nilai'=> 'uts',
                ],
                [
                    'nilai' => $nilaiUts
                ]
            );
        }

        foreach ($request->uas as $siswaId => $nilaiUas) {
            Nilai::updateOrCreate(
                [
                    'siswa_id'   => $siswaId,
                    'mengajar_id'=> $mengajar->id,
                    'materi_id'  => null,
                    'jenis_nilai'=> 'uas',
                ],
                [
                    'nilai' => $nilaiUas
                ]
            );
        }

        return back()->with('ok', 'Nilai UTS & UAS berhasil disimpan');
    }

    public function editMateri(Materi $materi)
{
    $mengajar = $materi->mengajar;

    abort_if(
        $mengajar->guru_id !== auth()->user()->guru->id,
        403
    );

    $siswa = Siswa::where('kelas_id', $mengajar->kelas_id)->get();

    // ambil nilai yang sudah ada
    $nilai = Nilai::where('materi_id', $materi->id)
        ->get()
        ->keyBy(fn ($n) => $n->siswa_id . '-' . $n->jenis_nilai);

    return view('guru.nilai.edit-materi', compact(
        'materi',
        'mengajar',
        'siswa',
        'nilai'
    ));
}


public function updateMateri(Request $request, Materi $materi)
{
    $mengajar = $materi->mengajar;

    abort_if(
        $mengajar->guru_id !== auth()->user()->guru->id,
        403
    );

    foreach ($request->nilai ?? [] as $siswa_id => $jenisNilai) {
        foreach ($jenisNilai as $tipe => $nilai) {

            // ⬇️ INI KUNCINYA
            // kosong DIANGGAP 0
            if ($nilai === null || $nilai === '') {
                $nilai = 0;
            }

            Nilai::updateOrCreate(
                [
                    'siswa_id'    => $siswa_id,
                    'materi_id'   => $materi->id,
                    'jenis_nilai' => $tipe,
                ],
                [
                    'mengajar_id' => $mengajar->id,
                    'nilai'       => $nilai, // 0 ikut dihitung
                ]
            );
        }
    }

    return redirect()
        ->route('guru.mengajar.show', $mengajar)
        ->with('ok', 'Nilai materi berhasil disimpan');
}

public function editUts(Mengajar $mengajar)
{
    abort_if($mengajar->guru_id !== auth()->user()->guru->id, 403);

    $siswa = $mengajar->kelas->siswa;

    $nilai = Nilai::where('mengajar_id', $mengajar->id)
        ->where('jenis_nilai', 'uts')
        ->get()
        ->keyBy('siswa_id');

    return view('guru.nilai.uts', compact(
        'mengajar','siswa','nilai'
    ));
}

public function updateUts(Request $request, Mengajar $mengajar)
{
    foreach ($request->nilai as $siswa_id => $nilaiUts) {

        // KALAU DIKOSONGKAN → DIANGGAP 0
        $nilaiUts = $nilaiUts === null ? 0 : $nilaiUts;

        Nilai::updateOrCreate(
            [
                'siswa_id' => $siswa_id,
                'mengajar_id' => $mengajar->id,
                'materi_id' => null,
                'jenis_nilai' => 'uts',
            ],
            [
                'nilai' => $nilaiUts
            ]
        );
    }

    return redirect()
        ->route('guru.mengajar.show', $mengajar)
        ->with('ok', 'Nilai UTS berhasil disimpan');
}

public function editUas(Mengajar $mengajar)
{
    abort_if($mengajar->guru_id !== auth()->user()->guru->id, 403);

    $siswa = $mengajar->kelas->siswa;

    $nilai = Nilai::where('mengajar_id', $mengajar->id)
        ->where('jenis_nilai', 'uas')
        ->get()
        ->keyBy('siswa_id');

    return view('guru.nilai.uas', compact(
        'mengajar','siswa','nilai'
    ));
}

public function updateUas(Request $request, Mengajar $mengajar)
{
    foreach ($request->nilai as $siswa_id => $nilaiUas) {

        $nilaiUas = $nilaiUas === null ? 0 : $nilaiUas;

        Nilai::updateOrCreate(
            [
                'siswa_id' => $siswa_id,
                'mengajar_id' => $mengajar->id,
                'materi_id' => null,
                'jenis_nilai' => 'uas',
            ],
            [
                'nilai' => $nilaiUas
            ]
        );
    }

    return redirect()
        ->route('guru.mengajar.show', $mengajar)
        ->with('ok', 'Nilai UAS berhasil disimpan');
}

}
