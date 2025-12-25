@extends('admin.layout')

@section('content')
<h4>Data Guru</h4>

<a href="{{ route('guru.create') }}" class="btn btn-primary mb-3">+ Tambah Guru</a>

@if(session('ok'))
<div class="alert alert-success">{{ session('ok') }}</div>
@endif

<table class="table table-bordered table-striped">
    <tr>
        <th>NIP</th>
        <th>Nama</th>
        <th>No HP</th>
        <th>Aksi</th>
    </tr>
    @foreach($guru as $g)
    <tr>
        <td>{{ $g->nip }}</td>
        <td>{{ $g->nama }}</td>
        <td>{{ $g->no_hp }}</td>
        <td>
            <a href="{{ route('guru.edit',$g) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('guru.destroy',$g) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus data guru?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
