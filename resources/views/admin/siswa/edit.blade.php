@extends('admin.layout')

@section('content')
<h4>Edit Data Siswa</h4>

<div class="card p-4">
<form method="POST" action="{{ route('siswa.update', $siswa->id) }}">
@csrf
@method('PUT')

<div class="mb-3">
    <label class="form-label">NIS</label>
    <input type="text" class="form-control"
           value="{{ $siswa->nis }}" disabled>
</div>

<div class="mb-3">
    <label class="form-label">Nama Siswa</label>
    <input type="text" name="nama" class="form-control"
           value="{{ old('nama', $siswa->nama) }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Kelas</label>
    <select name="kelas_id" class="form-control" required>
        @foreach($kelas as $k)
        <option value="{{ $k->id }}"
            {{ $siswa->kelas_id == $k->id ? 'selected' : '' }}>
            {{ $k->nama_kelas }}
        </option>
        @endforeach
    </select>
</div>

<button class="btn btn-primary">Update</button>
<a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>

</form>
</div>
@endsection
