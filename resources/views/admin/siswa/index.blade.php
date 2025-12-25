@extends('admin.layout')

@section('content')
<h4>Data Siswa</h4>

<a href="{{ route('siswa.create') }}" class="btn btn-primary mb-3">
    + Tambah Siswa
</a>

@if(session('ok'))
<div class="alert alert-success">{{ session('ok') }}</div>
@endif

<table class="table table-bordered table-striped">
    <tr>
        <th>NIS</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Aksi</th>
    </tr>

    @foreach($siswa as $s)
    <tr>
        <td>{{ $s->nis }}</td>
        <td>{{ $s->nama }}</td>
        <td>{{ $s->kelas->nama_kelas ?? '-' }}</td>
        <td>
            <a href="{{ route('siswa.edit', $s->id) }}"
               class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('siswa.destroy', $s->id) }}"
                  method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus data siswa?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
