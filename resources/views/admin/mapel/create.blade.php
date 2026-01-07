@extends('admin.layout')

@section('content')
<h4 class="mb-3">Tambah Mata Pelajaran</h4>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST" action="{{ route('mapel.store') }}" id="formMapel">
            @csrf

            {{-- NAMA MAPEL --}}
            <div class="mb-3">
                <label class="form-label fw-bold">
                    Nama Mata Pelajaran 
                </label>
                <input type="text"
                       name="nama_mapel"
                       id="nama_mapel"
                       class="form-control"
                       required>
            </div>

            {{-- KKM --}}
            <div class="mb-4">
                <label class="form-label fw-bold">
                    KKM 
                </label>
                <input type="number"
                       name="kkm"
                       id="kkm"
                       class="form-control"
                       min="0"
                       max="100"
                       required>
                <div class="invalid-feedback">
                    KKM harus 0–100
                </div>
            </div>

            {{-- ACTION --}}
            <div class="d-flex justify-content-between">
                <a href="{{ route('mapel.index') }}"
                   class="btn btn-secondary px-4">
                    Kembali
                </a>

                <button type="submit"
                        id="btnSubmit"
                        class="btn btn-success px-4"
                        disabled>
                    Simpan
                </button>
            </div>

        </form>

    </div>
</div>
@endsection

@push('scripts')
<script>
const namaMapel = document.getElementById('nama_mapel');
const kkm = document.getElementById('kkm');
const btn = document.getElementById('btnSubmit');

function validateMapel() {
    const namaValid = namaMapel.value.trim() !== '';
    const kkmValue  = parseInt(kkm.value);
    const kkmValid  = !isNaN(kkmValue) && kkmValue >= 0 && kkmValue <= 100;

    kkm.classList.toggle('is-invalid', !kkmValid);
    btn.disabled = !(namaValid && kkmValid);
}

namaMapel.addEventListener('input', validateMapel);
kkm.addEventListener('input', validateMapel);
</script>
@endpush
