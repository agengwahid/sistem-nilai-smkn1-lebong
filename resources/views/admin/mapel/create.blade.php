@extends('admin.layout')

@section('content')
<h4>Tambah Mata Pelajaran</h4>

<div class="card p-4">
<form method="POST" action="{{ route('mapel.store') }}">
@csrf

<div class="mb-3">
    <label class="form-label">Nama Mata Pelajaran</label>
    <input type="text" name="nama_mapel" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">KKM</label>
    <input type="number" name="kkm" class="form-control"
           min="0" max="100" required>
</div>

<button class="btn btn-success">Simpan</button>
<a href="{{ route('mapel.index') }}" class="btn btn-secondary">Kembali</a>

</form>
</div>
@endsection
