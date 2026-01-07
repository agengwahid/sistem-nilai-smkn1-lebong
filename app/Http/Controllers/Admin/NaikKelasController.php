<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NaikKelasController extends Controller
{
    public function index()
    {
        $tahunAjar = tahunAjarAktif();
        $kelas = Kelas::orderBy('tingkat')->get();

        return view('admin.naik-kelas.index', compact(
            'tahunAjar',
            'kelas'
        ));
    }

    public function proses(Request $request)
{
    $request->validate([
        'kelas_asal'   => 'required|exists:kelas,id',
        'kelas_tujuan' => 'nullable|exists:kelas,id',
    ]);

    $tahunAjar = tahunAjarAktif();
    $kelasAsal = Kelas::findOrFail($request->kelas_asal);

    DB::transaction(function () use ($request, $kelasAsal, $tahunAjar) {

        $siswaList = Siswa::where('kelas_id', $kelasAsal->id)
                          ->where('status', 'aktif')
                          ->get();

        foreach ($siswaList as $siswa) {

            // 🔴 KELAS XII → LULUS
            if ($kelasAsal->tingkat === 'XII') {

                $siswa->update([
                    'status' => 'lulus'
                ]);

                $siswa->riwayatKelas()->attach(
                    $kelasAsal->id,
                    ['tahun_ajar_id' => $tahunAjar->id]
                );

            }
            // 🟢 KELAS X / XI → NAIK
            else {

                $siswa->update([
                    'kelas_id' => $request->kelas_tujuan
                ]);

                $siswa->riwayatKelas()->attach(
                    $request->kelas_tujuan,
                    ['tahun_ajar_id' => $tahunAjar->id]
                );
            }
        }
    });

    return back()->with(
        'success',
        $kelasAsal->tingkat === 'XII'
            ? 'Siswa kelas XII berhasil diluluskan'
            : 'Siswa berhasil dinaikkan kelas'
    );
}
}
