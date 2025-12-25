@extends('admin.layout')

@section('content')
<h4>Penugasan Guru Mengajar</h4>

<a href="{{ route('mengajar.create') }}" class="btn btn-primary mb-3">
    + Tambah Penugasan
</a>

@if(session('ok'))
<div class="alert alert-success">{{ session('ok') }}</div>
@endif

<table class="table table-bordered table-striped">
<thead>
<tr>
    <th>Guru</th>
    <th>Kelas</th>
    <th>Mapel</th>
    <th>Tahun Ajar</th>
    <th width="120">Aksi</th>
</tr>
</thead>
<tbody>
@foreach($mengajar as $m)
<tr>
    <td>{{ $m->guru->nama }}</td>
    <td>{{ $m->kelas->nama_kelas }}</td>
    <td>{{ $m->mapel->nama_mapel }}</td>
    <td>{{ $m->tahunAjar->tahun }}</td>
    <td>
        <form action="{{ route('mengajar.destroy', $m) }}"
              method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm"
                onclick="return confirm('Hapus penugasan ini?')">
                Hapus
            </button>
        </form>
    </td>
</tr>
@endforeach
</tbody>
</table>
@endsection
