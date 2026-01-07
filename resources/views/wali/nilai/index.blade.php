@extends('wali.layout')

@section('content')
<h4>Nilai Anak (Semester Aktif)</h4>

<div class="alert alert-info">
    Tahun Ajar: <b>{{ $tahunAjar->tahun }}</b> |
    Semester: <b>{{ ucfirst($semester) }}</b>
</div>

<div class="row">
@forelse ($mengajar as $m)
    <div class="col-md-4">
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold">{{ $m->mapel->nama_mapel }}</h6>
                <small class="text-muted">
                    Guru: {{ $m->guru->nama }}
                </small>

                <a href="{{ route('wali.nilai.show', $m->id) }}"
                   class="btn btn-primary btn-sm w-100 mt-2">
                    Lihat Detail Nilai
                </a>
            </div>
        </div>
    </div>
@empty
    <div class="col-12">
        <div class="alert alert-warning">
            Belum ada data nilai
        </div>
    </div>
@endforelse
</div>
@endsection
