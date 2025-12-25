@extends('admin.layout')

@section('content')
<h4>Edit Data Guru</h4>

<div class="card p-4">
    <form method="POST" action="{{ route('guru.update', $guru->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">NIP</label>
            <input type="text" class="form-control"
                   value="{{ $guru->nip }}" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Guru</label>
            <input type="text" name="nama" class="form-control"
                   value="{{ old('nama', $guru->nama) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">No HP</label>
            <input type="text" name="no_hp" class="form-control"
                   value="{{ old('no_hp', $guru->no_hp) }}">
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('guru.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection
