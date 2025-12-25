@extends('guru.layout')

@section('content')
<h4 class="mb-2">Daftar Mengajar</h4>
<p class="text-muted">Kelas dan mata pelajaran yang Anda ampu</p>

@if($mengajar->isEmpty())
    <div class="alert alert-warning">
        Belum ada data mengajar.
    </div>
@else

<div class="row">
@foreach($mengajar as $m)
<div class="col-md-4">
    <div class="card mb-3">
        <div class="card-body">
            <h6 class="fw-bold">
                {{ $m->mapel->nama_mapel }}
            </h6>

            <p class="mb-1">
                Kelas: <strong>{{ $m->kelas->nama_kelas }}</strong>
            </p>

            <p class="text-muted small">
                Tahun Ajar: {{ $m->tahunAjar->nama }}
            </p>

            <a href="{{ route('guru.mengajar.show', $m) }}"
               class="btn btn-primary btn-sm w-100">
                Masuk Kelas
            </a>
        </div>
    </div>
</div>
@endforeach
</div>

@endif
@endsection
