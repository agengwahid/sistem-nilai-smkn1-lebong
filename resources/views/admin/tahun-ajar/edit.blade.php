@extends('admin.layout')

@section('content')
<h4>Edit Tahun Ajar</h4>

<form action="{{ route('admin.tahun-ajar.update', $tahunAjar->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Tahun Ajar</label>
        <input type="text" name="tahun" class="form-control"
               value="{{ $tahunAjar->tahun }}" required>
    </div>

    <div class="mb-3">
        <label>Semester Aktif</label>
        <select name="semester_aktif" class="form-control">
            <option value="ganjil" @selected($tahunAjar->semester_aktif=='ganjil')>Ganjil</option>
            <option value="genap" @selected($tahunAjar->semester_aktif=='genap')>Genap</option>
        </select>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('admin.tahun-ajar.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
