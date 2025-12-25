@extends('admin.layout')

@section('content')
<h4>Data Mata Pelajaran</h4>

<a href="{{ route('mapel.create') }}" class="btn btn-primary mb-3">
    + Tambah Mapel
</a>

@if(session('ok'))
<div class="alert alert-success">{{ session('ok') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Nama Mata Pelajaran</th>
            <th>KKM</th>
            <th width="160">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($mapel as $m)
        <tr>
            <td>{{ $m->nama_mapel }}</td>
            <td>{{ $m->kkm }}</td>
            <td>
                <a href="{{ route('mapel.edit', $m) }}"
                   class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('mapel.destroy', $m) }}"
                      method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus mapel ini?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
