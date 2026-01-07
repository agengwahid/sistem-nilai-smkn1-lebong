@extends('siswa.layout')

@section('content')
<h4>Daftar Mata Pelajaran</h4>

<div class="alert alert-info">
    Tahun Ajar: <strong>{{ $tahunAjar->tahun }}</strong> |
    Semester: <strong>{{ ucfirst($semester) }}</strong>
</div>

<div class="row">
@forelse ($mengajar as $m)
    <div class="col-md-4">
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold">{{ $m->mapel->nama_mapel }}</h6>
                <p class="text-muted mb-2">
                    Guru: {{ $m->guru->nama }}
                </p>

                <a href="{{ route('siswa.nilai.show', $m->id) }}"
                   class="btn btn-primary btn-sm w-100">
                    Lihat Nilai
                </a>
            </div>
        </div>
    </div>
@empty
    <div class="col-12">
        <div class="alert alert-warning">
            Belum ada mata pelajaran
        </div>
    </div>
@endforelse
</div>
@endsection
