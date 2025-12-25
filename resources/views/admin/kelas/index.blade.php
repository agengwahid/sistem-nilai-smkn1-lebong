@extends('admin.layout')

@section('content')
<h4>Data Kelas</h4>

<a href="{{ route('kelas.create') }}" class="btn btn-primary mb-3">
    + Tambah Kelas
</a>

@if(session('ok'))
<div class="alert alert-success">{{ session('ok') }}</div>
@endif

<table class="table table-bordered table-striped">
    <tr>
        <th>Nama Kelas</th>
        <th>Wali Kelas</th>
        <th>Aksi</th>
    </tr>

    @foreach($kelas as $k)
    <tr>
        <td>{{ $k->nama_kelas }}</td>
        <td>{{ $k->waliKelas->nama ?? '-' }}</td>
        <td>
            <a href="{{ route('kelas.edit', $k->id) }}"
               class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('kelas.destroy', $k->id) }}"
                  method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus data kelas?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
