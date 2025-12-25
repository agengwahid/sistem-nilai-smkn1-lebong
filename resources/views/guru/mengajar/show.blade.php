@extends('guru.layout')

@section('content')

{{-- ================= FLASH MESSAGE ================= --}}
@if(session('ok'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('ok') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- ================= HEADER ================= --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">{{ $mengajar->mapel->nama_mapel }}</h4>
        <small class="text-muted">
            Kelas {{ $mengajar->kelas->nama_kelas }}
        </small>
    </div>

    <a href="{{ route('guru.rekap.kelas', $mengajar) }}"
       class="btn btn-info btn-sm">
        📊 Rekap Nilai
    </a>
</div>

<hr>

{{-- ================= MATERI ================= --}}
<div class="d-flex justify-content-between align-items-center mb-2">
    <h5 class="mb-0">Materi Pembelajaran</h5>

    <button class="btn btn-success btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#modalTambahMateri">
        ➕ Tambah Materi
    </button>
</div>

@if($materi->count() == 0)
<div class="alert alert-info">
    Belum ada materi pembelajaran.
</div>
@endif

<div class="row">
@foreach($materi as $m)
<div class="col-md-3">
    <div class="card mb-3 shadow-sm position-relative">

        {{-- ICON EDIT & HAPUS --}}
        <div class="position-absolute top-0 end-0 p-2">
            <button class="btn btn-link p-0 text-warning"
                    data-bs-toggle="modal"
                    data-bs-target="#modalEditMateri{{ $m->id }}"
                    title="Edit Materi">
                ✏️
            </button>

            <form method="POST"
                  action="{{ route('guru.materi.destroy', $m) }}"
                  class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="btn btn-link p-0 text-danger"
                        onclick="return confirm('Hapus materi ini?')">
                    🗑
                </button>
            </form>
        </div>

        <div class="card-body">
            <h6 class="fw-bold">{{ $m->judul }}</h6>

            @if($m->deskripsi)
            <p class="text-muted small">
                {{ Str::limit($m->deskripsi, 60) }}
            </p>
            @endif

            <a href="{{ route('guru.nilai.materi.edit', $m) }}"
               class="btn btn-outline-primary btn-sm w-100">
                👁 Lihat / Edit Nilai
            </a>
        </div>
    </div>
</div>

{{-- ================= MODAL EDIT MATERI ================= --}}
<div class="modal fade"
     id="modalEditMateri{{ $m->id }}"
     tabindex="-1">
<div class="modal-dialog modal-md modal-dialog-centered">
<div class="modal-content">

<form method="POST"
      action="{{ route('guru.materi.update', $m) }}">
@csrf
@method('PUT')

<div class="modal-header">
    <h5 class="modal-title">Edit Materi</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <div class="mb-3">
        <label class="form-label">Judul Materi</label>
        <input type="text"
               name="judul"
               class="form-control"
               value="{{ $m->judul }}"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi"
                  class="form-control"
                  rows="3">{{ $m->deskripsi }}</textarea>
    </div>
</div>

<div class="modal-footer">
    <button type="button"
            class="btn btn-secondary"
            data-bs-dismiss="modal">
        Batal
    </button>

    <button class="btn btn-warning">
        Simpan Perubahan
    </button>
</div>

</form>

</div>
</div>
</div>
@endforeach
</div>

{{-- ================= EVALUASI SEMESTER ================= --}}
<hr>
<h5 class="mb-3">Evaluasi Semester</h5>

<div class="row mb-4">

    {{-- CARD UTS --}}
    <div class="col-md-3">
        <div class="card shadow-sm border-primary">
            <div class="card-body text-center">
                <h6 class="fw-bold">📘 UTS</h6>
                <p class="text-muted small">Ujian Tengah Semester</p>

                <a href="{{ route('guru.nilai.uts.edit', $mengajar) }}"
                   class="btn btn-outline-primary btn-sm w-100">
                    Lihat / Edit Nilai
                </a>
            </div>
        </div>
    </div>

    {{-- CARD UAS --}}
    <div class="col-md-3">
        <div class="card shadow-sm border-danger">
            <div class="card-body text-center">
                <h6 class="fw-bold">📕 UAS</h6>
                <p class="text-muted small">Ujian Akhir Semester</p>

                <a href="{{ route('guru.nilai.uas.edit', $mengajar) }}"
                   class="btn btn-outline-danger btn-sm w-100">
                    Lihat / Edit Nilai
                </a>
            </div>
        </div>
    </div>

</div>

{{-- ================= MODAL TAMBAH MATERI ================= --}}
<div class="modal fade"
     id="modalTambahMateri"
     tabindex="-1">
<div class="modal-dialog modal-md modal-dialog-centered">
<div class="modal-content">

<form method="POST"
      action="{{ route('guru.materi.store', $mengajar) }}">
@csrf

<div class="modal-header">
    <h5 class="modal-title">Tambah Materi</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <div class="mb-3">
        <label class="form-label">Judul Materi</label>
        <input type="text"
               name="judul"
               class="form-control"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi"
                  class="form-control"
                  rows="3"></textarea>
    </div>
</div>

<div class="modal-footer">
    <button type="button"
            class="btn btn-secondary"
            data-bs-dismiss="modal">
        Batal
    </button>

    <button class="btn btn-success">
        Simpan Materi
    </button>
</div>

</form>

</div>
</div>
</div>

@endsection
