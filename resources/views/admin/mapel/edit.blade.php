@extends('admin.layout')

@section('content')
<h4>Edit Mata Pelajaran</h4>

<div class="card p-4">
<form method="POST" action="{{ route('mapel.update', $mapel) }}">
@csrf
@method('PUT')

<div class="mb-3">
    <label class="form-label">Nama Mata Pelajaran</label>
    <input type="text" name="nama_mapel" class="form-control"
           value="{{ old('nama_mapel', $mapel->nama_mapel) }}" required>
</div>

<div class="mb-3">
    <label class="form-label">KKM</label>
    <input type="number" name="kkm" class="form-control"
           min="0" max="100"
           value="{{ old('kkm', $mapel->kkm) }}" required>
</div>

<button class="btn btn-primary">Update</button>
<a href="{{ route('mapel.index') }}" class="btn btn-secondary">Kembali</a>

</form>
</div>
@endsection
