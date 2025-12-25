<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Mengajar;
use Illuminate\Support\Facades\Auth;

class MengajarController extends Controller
{
    public function index()
    {
        $guru = Auth::user()->guru;

        $mengajar = Mengajar::with(['kelas', 'mapel', 'tahunAjar'])
            ->where('guru_id', $guru->id)
            ->get();

        return view('guru.mengajar.index', compact('mengajar'));
    }

    public function show(Mengajar $mengajar)
    {
        // keamanan: guru hanya boleh buka kelasnya
        if ($mengajar->guru_id !== auth()->user()->guru->id) {
        abort(403);
        }

        // ambil materi berdasarkan mengajar
        $materi = $mengajar->materi()->orderBy('created_at')->get();

        // ambil siswa di kelas tersebut
        $siswa = $mengajar->kelas->siswa;

        return view('guru.mengajar.show', compact(
            'mengajar',
            'materi',
            'siswa'
        ));
    }

    private function authorizeMengajar(Mengajar $mengajar)
    {
        if ($mengajar->guru_id !== Auth::user()->guru->id) {
            abort(403);
        }
    }
}
