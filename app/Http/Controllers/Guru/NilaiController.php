<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\Mengajar;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    /**
     * =========================
     * NILAI MATERI (TUGAS & UH)
     * =========================
     */
    public function materi(Materi $materi)
{
    $mengajar = $materi->mengajar;

    abort_if($mengajar->guru_id !== auth()->user()->guru->id, 403);

    $semester  = semesterAktif();
    $tahunAjar = tahunAjarAktif();

    // 🔒 CEK TAHUN AJAR
    if ($mengajar->tahun_ajar_id !== $tahunAjar->id) {
        abort(403, 'Tahun ajar sudah tidak aktif');
    }

    // ✅ SISWA AKTIF SAJA
    $siswa = Siswa::where('kelas_id', $mengajar->kelas_id)
                  ->where('status', 'aktif')
                  ->get();

    $nilai = Nilai::where('materi_id', $materi->id)
        ->where('semester', $semester)
        ->where('tahun_ajar_id', $tahunAjar->id)
        ->get()
        ->keyBy(fn ($n) => $n->siswa_id . '-' . $n->jenis_nilai);

    return view('guru.nilai.edit-materi', compact(
        'materi',
        'mengajar',
        'siswa',
        'nilai',
        'semester'
    ));
}


    public function updateMateri(Request $request, Materi $materi)
{
    $mengajar = $materi->mengajar;
    abort_if($mengajar->guru_id !== auth()->user()->guru->id, 403);

    $tahunAjar = tahunAjarAktif();
    $semester  = semesterAktif();

    if ($mengajar->tahun_ajar_id !== $tahunAjar->id) {
        abort(403, 'Tahun ajar sudah tidak aktif');
    }

    $locked = Nilai::where('mengajar_id', $mengajar->id)
        ->where('tahun_ajar_id', $tahunAjar->id)
        ->where('semester', $semester)
        ->where('status','terkunci')
        ->exists();

    if ($locked) abort(403, 'Nilai sudah dikunci');

    foreach ($request->nilai ?? [] as $siswaId => $jenis) {
        foreach ($jenis as $tipe => $angka) {
            Nilai::updateOrCreate(
                [
                    'siswa_id'      => $siswaId,
                    'mengajar_id'   => $mengajar->id,
                    'materi_id'     => $materi->id,
                    'jenis_nilai'   => $tipe,
                    'semester'      => $semester,
                    'tahun_ajar_id' => $tahunAjar->id,
                ],
                [
                    'nilai'  => ($angka === '' || $angka === null) ? 0 : $angka,
                    'status' => 'draft'
                ]
            );
        }
    }

    return redirect()
        ->route('guru.mengajar.show', $mengajar->id)
        ->with('success', 'Nilai materi berhasil disimpan');
}

    /**
     * =========================
     * UTS
     * =========================
     */
    public function editUTS(Mengajar $mengajar)
{
    abort_if($mengajar->guru_id !== auth()->user()->guru->id, 403);

    $semester  = semesterAktif();
    $tahunAjar = tahunAjarAktif();

    if ($mengajar->tahun_ajar_id !== $tahunAjar->id) {
        abort(403, 'Tahun ajar sudah tidak aktif');
    }

    $locked = Nilai::where('mengajar_id', $mengajar->id)
        ->where('tahun_ajar_id', $tahunAjar->id)
        ->where('semester', $semester)
        ->where('status','terkunci')
        ->exists();

    if ($locked) abort(403, 'Nilai sudah dikunci');

    $siswa = Siswa::where('kelas_id', $mengajar->kelas_id)
                  ->where('status', 'aktif')
                  ->get();

    $nilai = Nilai::where('mengajar_id', $mengajar->id)
        ->where('jenis_nilai', 'uts')
        ->where('semester', $semester)
        ->where('tahun_ajar_id', $tahunAjar->id)
        ->get()
        ->keyBy('siswa_id');

    return view('guru.nilai.uts', compact(
        'mengajar','siswa','nilai','semester'
    ));
}

    public function storeUTS(Request $request, Mengajar $mengajar)
    {
        abort_if(
            $mengajar->guru_id !== auth()->user()->guru->id,
            403
        );

        $semester = semesterAktif();

        foreach ($request->uts ?? [] as $siswaId => $angka) {
            Nilai::updateOrCreate(
                [
                    'siswa_id'    => $siswaId,
                    'mengajar_id' => $mengajar->id,
                    'jenis_nilai' => 'uts',
                    'semester'    => $semester,
                    'tahun_ajar_id' => tahunAjarAktif()->id,
                ],
                [
                    'nilai' => ($angka === null || $angka === '') ? 0 : $angka,
                    'status' => 'draft',
                ]
            );
        }

        return redirect()
            ->route('guru.mengajar.show', $mengajar->id)
            ->with(
                'success',
                'Nilai UTS semester ' . ucfirst($semester) . ' berhasil disimpan'
    );

    }

    /**
     * =========================
     * UAS
     * =========================
     */
    public function editUAS(Mengajar $mengajar)
{
    abort_if($mengajar->guru_id !== auth()->user()->guru->id, 403);

    $semester  = semesterAktif();
    $tahunAjar = tahunAjarAktif();

    if ($mengajar->tahun_ajar_id !== $tahunAjar->id) {
        abort(403, 'Tahun ajar sudah tidak aktif');
    }

    $locked = Nilai::where('mengajar_id', $mengajar->id)
        ->where('tahun_ajar_id', $tahunAjar->id)
        ->where('semester', $semester)
        ->where('status','terkunci')
        ->exists();

    if ($locked) abort(403, 'Nilai sudah dikunci');

    $siswa = Siswa::where('kelas_id', $mengajar->kelas_id)
                  ->where('status', 'aktif')
                  ->get();

    $nilai = Nilai::where('mengajar_id', $mengajar->id)
        ->where('jenis_nilai', 'uas')
        ->where('semester', $semester)
        ->where('tahun_ajar_id', $tahunAjar->id)
        ->get()
        ->keyBy('siswa_id');

    return view('guru.nilai.uas', compact(
        'mengajar','siswa','nilai','semester'
    ));
}

    public function storeUAS(Request $request, Mengajar $mengajar)
    {
        abort_if(
            $mengajar->guru_id !== auth()->user()->guru->id,
            403
        );

        $semester = semesterAktif();

        foreach ($request->uas ?? [] as $siswaId => $angka) {
            Nilai::updateOrCreate(
                [
                    'siswa_id'    => $siswaId,
                    'mengajar_id' => $mengajar->id,
                    'jenis_nilai' => 'uas',
                    'semester'    => $semester,
                    'tahun_ajar_id' => tahunAjarAktif()->id,
                ],
                [
                    'nilai' => ($angka === null || $angka === '') ? 0 : $angka,
                    'status' => 'draft',
                ]
            );
        }

        return redirect()
            ->route('guru.mengajar.show', $mengajar->id)
            ->with(
                'success',
                'Nilai UAS semester ' . ucfirst($semester) . ' berhasil disimpan'
            );
    }

    public function kunciNilai(Mengajar $mengajar)
{
    abort_if($mengajar->guru_id !== auth()->user()->guru->id, 403);

    $tahunAjar = tahunAjarAktif();
    $semester  = semesterAktif();

    // pastikan ada nilai
    $adaNilai = Nilai::where('mengajar_id', $mengajar->id)
        ->where('tahun_ajar_id', $tahunAjar->id)
        ->where('semester', $semester)
        ->exists();

    if (! $adaNilai) {
        return back()->with('error', 'Belum ada nilai untuk dikunci');
    }

    // kunci semua nilai
    Nilai::where('mengajar_id', $mengajar->id)
        ->where('tahun_ajar_id', $tahunAjar->id)
        ->where('semester', $semester)
        ->update(['status' => 'terkunci']);

    return back()->with('success', 'Nilai berhasil dikunci');
}

}
