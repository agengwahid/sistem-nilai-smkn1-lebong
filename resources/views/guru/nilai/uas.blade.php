@extends('guru.layout')

@section('content')
<h5 class="mb-3">
    📕 Nilai UAS – {{ $mengajar->mapel->nama_mapel }}
</h5>

<form method="POST"
      action="{{ route('guru.nilai.uas.update', $mengajar) }}">
@csrf
@method('PUT')

<table class="table table-bordered align-middle">
<tr class="table-secondary">
    <th>Nama Siswa</th>
    <th width="150">Nilai UAS</th>
</tr>

@foreach($siswa as $s)
<tr>
<td>{{ $s->nama }}</td>
<td>
<input type="number"
       name="nilai[{{ $s->id }}]"
       class="form-control"
       min="0" max="100"
       value="{{ optional($nilai->get($s->id))->nilai }}">
</td>
</tr>
@endforeach
</table>

<button class="btn btn-danger">
    💾 Simpan Nilai UAS
</button>

<a href="{{ route('guru.mengajar.show', $mengajar) }}"
   class="btn btn-secondary">
    Kembali
</a>
</form>
@endsection
