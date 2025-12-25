@extends('guru.layout')

@section('content')
<h5>Edit Materi</h5>

<div class="card">
<div class="card-body">

<form method="POST"
      action="{{ route('guru.materi.update', $materi) }}">
@csrf
@method('PUT')

<div class="mb-2">
    <label>Judul Materi</label>
    <input type="text"
           name="judul"
           class="form-control"
           value="{{ $materi->judul }}"
           required>
</div>

<div class="mb-2">
    <label>Deskripsi</label>
    <textarea name="deskripsi"
              class="form-control"
              rows="3">{{ $materi->deskripsi }}</textarea>
</div>

<button class="btn btn-primary btn-sm">Simpan</button>
<a href="{{ route('guru.mengajar.show', $materi->mengajar_id) }}"
   class="btn btn-secondary btn-sm">Kembali</a>

</form>
</div>
</div>
@endsection
