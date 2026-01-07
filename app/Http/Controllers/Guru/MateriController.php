<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\Mengajar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MateriController extends Controller
{
    public function index()
{
    $guru = Auth::user()->guru;
    $semester = semesterAktif();

    $materi = Materi::where('semester', $semester)
        ->whereHas('mengajar', function ($q) use ($guru) {
            $q->where('guru_id', $guru->id)
              ->whereHas('tahunAjar', fn ($t) => $t->where('aktif', 1));
        })
        ->with('mengajar.kelas', 'mengajar.mapel')
        ->get();

    return view('guru.materi.index', compact('materi','semester'));
}

    public function create()
    {
        $mengajar = Mengajar::where('guru_id', Auth::user()->guru->id)->get();
        return view('guru.materi.create', compact('mengajar'));
    }

    public function store(Request $request, Mengajar $mengajar)
    {
    if ($mengajar->guru_id !== auth()->user()->guru->id) {
        abort(403);
    }

    $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
    ]);

    Materi::create([
        'mengajar_id' => $mengajar->id,
        'judul'       => $request->judul,
        'deskripsi'   => $request->deskripsi,
        'semester' => $mengajar->semester,

    ]);

    return back()->with('ok', 'Materi semester '.$mengajar->semester.' berhasil ditambahkan');
}


    public function edit(Materi $materi)
    {
        $this->authorizeMateri($materi);

        return view('guru.materi.edit', compact('materi'));
    }

    public function update(Request $request, Materi $materi)
    {
        $this->authorizeMateri($materi);

        $materi->update($request->only('judul', 'deskripsi'));

        return redirect()
        ->route('guru.mengajar.show', $materi->mengajar_id)
        ->with('ok', 'Materi berhasil diperbarui');

    }

    public function destroy(Materi $materi)
    {
        $this->authorizeMateri($materi);

        $materi->delete();
        return back()->with('success', 'Materi berhasil dihapus');
    }

    private function authorizeMateri(Materi $materi)
    {
        if ($materi->mengajar->guru_id !== Auth::user()->guru->id) {
            abort(403);
        }
    }
}
