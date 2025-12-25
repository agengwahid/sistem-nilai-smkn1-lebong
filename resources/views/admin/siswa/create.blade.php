@extends('admin.layout')

@section('content')
<h4>Tambah Siswa</h4>

<div class="card p-4">
<form method="POST" action="{{ route('siswa.store') }}">
@csrf

<div class="mb-3">
    <label class="form-label">NIS</label>
    <input type="text" name="nis" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Nama Siswa</label>
    <input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Kelas</label>
    <select name="kelas_id" class="form-control" required>
        <option value="">-- Pilih Kelas --</option>
        @foreach($kelas as $k)
        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
        @endforeach
    </select>
</div>

<button class="btn btn-success">Simpan</button>
<a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>

</form>
</div>
@endsection
