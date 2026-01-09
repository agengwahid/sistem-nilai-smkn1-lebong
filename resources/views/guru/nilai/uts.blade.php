@extends('guru.layout')

@section('content')
<div class="card">
    <div class="card-header bg-light">
        <h5 class="mb-0">
            Nilai UTS – Semester {{ ucfirst($semester) }}
        </h5>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('guru.nilai.uts.store', $mengajar) }}">
            @csrf

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-secondary text-center">
                        <tr>
                            <th>Nama Siswa</th>
                            <th width="150">Nilai UTS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswa as $s)
                        <tr>
                            <td>{{ $s->nama }}</td>
                            <td>
                                <input type="number"
                                       name="uts[{{ $s->id }}]"
                                       value="{{ $nilai[$s->id]->nilai ?? '' }}"
                                       class="form-control text-center"
                                       min="0"
                                       max="100"
                                       placeholder="0–100">
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted">
                                Tidak ada siswa di kelas ini pada tahun ajar aktif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ACTION BUTTON --}}
            <div class="d-flex justify-content-between mt-3">
                <a href="{{ route('guru.mengajar.show', $mengajar->id) }}"
                   class="btn btn-secondary">
                    ← Kembali
                </a>

                <button class="btn btn-success px-4">
                    💾 Simpan Nilai
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
