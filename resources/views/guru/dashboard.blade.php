@extends('guru.layout')

@section('content')
<h4>Dashboard Guru</h4>
<p class="text-muted">Ringkasan aktivitas mengajar</p>

<div class="row">
    <div class="col-md-4">
        <div class="card p-3">
            <h6>Total Kelas / Mapel Diampu</h6>
            <h2 class="fw-bold">{{ $totalMengajar }}</h2>
        </div>
    </div>
</div>

<hr>

<a href="{{ route('guru.mengajar.index') }}"
   class="btn btn-primary mt-2">
   Lihat Daftar Mengajar
</a>

@endsection
