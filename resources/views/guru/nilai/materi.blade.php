@extends('guru.layout')

@section('content')
<h4 class="mb-1">
    Input Nilai Materi
</h4>

<p class="text-muted">
    {{ $mengajar->mapel->nama_mapel }} —
    Kelas {{ $mengajar->kelas->nama_kelas }}
</p>

<hr>

<h5 class="mb-3">
    Materi: {{ $materi->judul }}
</h5>

@if(session('ok'))
<div class="alert alert-success">{{ session('ok') }}</div>
@endif

<form method="POST"
      action="{{ route('guru.nilai.materi.store', $materi) }}">
@csrf

<div class="table-responsive">
<table class="table table-bordered align-middle">
<thead class="table-secondary">
<tr>
    <th>Nama Siswa</th>
    <th width="120">Tugas</th>
    <th width="120">UH</th>
</tr>
</thead>

<tbody>
@foreach($siswa as $s)
<tr>
    <td>{{ $s->nama }}</td>

    <td>
        <input type="number"
               name="tugas[{{ $s->id }}]"
               class="form-control"
               min="0" max="100">
    </td>

    <td>
        <input type="number"
               name="uh[{{ $s->id }}]"
               class="form-control"
               min="0" max="100">
    </td>
</tr>
@endforeach
</tbody>
</table>
</div>

<button class="btn btn-success">
    Simpan Nilai Materi
</button>

<a href="{{ route('guru.mengajar.show', $mengajar) }}"
   class="btn btn-secondary">
   Kembali
</a>

</form>
@endsection
