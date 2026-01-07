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
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-semibold mb-1">
            {{ $mengajar->mapel->nama_mapel }}
        </h4>
        <small class="text-muted">
            Kelas {{ $mengajar->kelas->nama_kelas }} •
            Tahun Ajar {{ $mengajar->tahunAjar->tahun }}
        </small>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('guru.rekap.kelas', $mengajar) }}"
           class="btn btn-primary btn-sm btn-header">
            📊 Rekap Nilai
        </a>

        <button class="btn btn-success btn-sm btn-header"
                data-bs-toggle="modal"
                data-bs-target="#modalTambahMateri">
            + Tambah Materi
        </button>
    </div>
</div>

<hr class="my-3">

{{-- ================= MATERI ================= --}}
<h6 class="fw-semibold mb-3">Materi Pembelajaran</h6>

@if($materi->isEmpty())
<div class="alert alert-light border">
    Belum ada materi pembelajaran.
</div>
@else
<div class="row g-3">

@foreach($materi as $m)
<div class="col-md-4 col-lg-3">

    <div class="card materi-card h-100">
        <div class="card-body p-3 d-flex flex-column">

            {{-- JUDUL + AKSI --}}
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h6 class="fw-semibold mb-0 text-truncate">
                    {{ $m->judul }}
                </h6>

                <div class="materi-action">

                    {{-- EDIT --}}
                    <button type="button"
                            class="icon-action icon-edit"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditMateri{{ $m->id }}"
                            title="Edit Materi">
                        <i class="bi bi-pencil-square"></i>
                    </button>

                    {{-- HAPUS --}}
                    <form method="POST"
                          action="{{ route('guru.materi.destroy', $m) }}"
                          class="form-hapus d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="icon-action icon-delete"
                                title="Hapus Materi">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>

                </div>
            </div>

            <small class="text-muted mb-3">
                {{ Str::limit($m->deskripsi, 65) }}
            </small>

            <a href="{{ route('guru.nilai.materi.edit', $m) }}"
               class="btn btn-outline-primary btn-sm mt-auto w-100 btn-action">
                Kelola Nilai
            </a>
        </div>
    </div>
</div>

{{-- ================= MODAL EDIT ================= --}}
<div class="modal fade"
     id="modalEditMateri{{ $m->id }}"
     tabindex="-1"
     aria-hidden="true">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">

<form method="POST"
      action="{{ route('guru.materi.update', $m) }}">
@csrf
@method('PUT')

<div class="modal-header">
    <h6 class="modal-title">Edit Materi</h6>
    <button type="button"
            class="btn-close"
            data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <div class="mb-2">
        <label class="form-label small">Judul</label>
        <input type="text"
               name="judul"
               class="form-control form-control-sm"
               value="{{ $m->judul }}"
               required>
    </div>

    <div class="mb-2">
        <label class="form-label small">Deskripsi</label>
        <textarea name="deskripsi"
                  class="form-control form-control-sm"
                  rows="3">{{ $m->deskripsi }}</textarea>
    </div>
</div>

<div class="modal-footer">
    <button type="button"
            class="btn btn-secondary btn-sm"
            data-bs-dismiss="modal">
        Batal
    </button>

    <button type="submit"
            class="btn btn-primary btn-sm">
        Simpan
    </button>
</div>

</form>

</div>
</div>
</div>

@endforeach
</div>
@endif

{{-- ================= EVALUASI ================= --}}
<hr class="my-4">
<h6 class="fw-semibold mb-3">Evaluasi Semester</h6>

<div class="row g-3">

    <div class="col-md-3">
        <div class="card evaluasi-card h-100">
            <div class="card-body text-center p-3">
                <div class="fs-4 mb-1">📘</div>
                <div class="fw-semibold small">UTS</div>
                <small class="text-muted mb-3 d-block">
                    Ujian Tengah Semester
                </small>

                <a href="{{ route('guru.nilai.uts.edit', $mengajar) }}"
                   class="btn btn-outline-primary btn-sm w-100 btn-action">
                    Kelola Nilai
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card evaluasi-card h-100">
            <div class="card-body text-center p-3">
                <div class="fs-4 mb-1">📕</div>
                <div class="fw-semibold small">UAS</div>
                <small class="text-muted mb-3 d-block">
                    Ujian Akhir Semester
                </small>

                <a href="{{ route('guru.nilai.uas.edit', $mengajar) }}"
                   class="btn btn-outline-primary btn-sm w-100 btn-action">
                    Kelola Nilai
                </a>
            </div>
        </div>
    </div>

</div>

{{-- ================= MODAL TAMBAH ================= --}}
<div class="modal fade"
     id="modalTambahMateri"
     tabindex="-1"
     aria-hidden="true">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">

<form method="POST"
      action="{{ route('guru.materi.store', $mengajar) }}">
@csrf

<div class="modal-header">
    <h6 class="modal-title">Tambah Materi</h6>
    <button type="button"
            class="btn-close"
            data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <div class="mb-2">
        <label class="form-label small">Judul</label>
        <input type="text"
               name="judul"
               class="form-control form-control-sm"
               required>
    </div>

    <div class="mb-2">
        <label class="form-label small">Deskripsi</label>
        <textarea name="deskripsi"
                  class="form-control form-control-sm"
                  rows="3"></textarea>
    </div>
</div>

<div class="modal-footer">
    <button type="button"
            class="btn btn-secondary btn-sm"
            data-bs-dismiss="modal">
        Batal
    </button>

    <button type="submit"
            class="btn btn-success btn-sm">
        Simpan
    </button>
</div>

</form>

</div>
</div>
</div>

@endsection
