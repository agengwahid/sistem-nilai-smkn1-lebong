@extends('admin.layout')

@section('content')
<h4>Penugasan Guru Mengajar</h4>

<div class="card p-4">
<form method="POST" action="{{ route('mengajar.store') }}">
@csrf

<div class="mb-3">
    <label>Guru</label>
    <select name="guru_id" class="form-control" required>
        <option value="">-- Pilih Guru --</option>
        @foreach($guru as $g)
        <option value="{{ $g->id }}">{{ $g->nama }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Kelas</label>
    <select name="kelas_id" class="form-control" required>
        <option value="">-- Pilih Kelas --</option>
        @foreach($kelas as $k)
        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Mata Pelajaran</label>
    <select name="mapel_id" class="form-control" required>
        <option value="">-- Pilih Mapel --</option>
        @foreach($mapel as $m)
        <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
        @endforeach
    </select>
</div>

<input type="hidden" name="tahun_ajar_id" value="{{ $tahun->id }}">

<button class="btn btn-success">Simpan</button>
<a href="{{ route('mengajar.index') }}" class="btn btn-secondary">Kembali</a>

</form>
</div>
@endsection
