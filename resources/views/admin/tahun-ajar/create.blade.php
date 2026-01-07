@extends('admin.layout')

@section('content')
<h4>Tambah Tahun Ajar</h4>

<form action="{{ route('admin.tahun-ajar.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Tahun Ajar</label>
        <input type="text" name="tahun" class="form-control"
               placeholder="2024/2025" required>
    </div>

    <div class="mb-3">
        <label>Semester Aktif</label>
        <select name="semester_aktif" class="form-control" required>
            <option value="ganjil">Ganjil</option>
            <option value="genap">Genap</option>
        </select>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.tahun-ajar.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</form>
@endsection
