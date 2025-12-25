@extends('admin.layout')

@section('content')
<h4>Tambah Kelas</h4>

<div class="card p-4">
<form method="POST" action="{{ route('kelas.store') }}">
@csrf

<div class="mb-3">
    <label class="form-label">Nama Kelas</label>
    <input type="text" name="nama_kelas" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Wali Kelas</label>
    <select name="wali_kelas_id" class="form-control">
        <option value="">-- Pilih Guru --</option>
        @foreach($guru as $g)
        <option value="{{ $g->id }}">{{ $g->nama }}</option>
        @endforeach
    </select>
</div>

<button class="btn btn-success">Simpan</button>
<a href="{{ route('kelas.index') }}" class="btn btn-secondary">Kembali</a>

</form>
</div>
@endsection
