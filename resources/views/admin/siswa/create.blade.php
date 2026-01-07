@extends('admin.layout')

@section('content')
<h4 class="mb-3">Tambah Siswa</h4>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST" action="{{ route('siswa.store') }}" id="formSiswa">
            @csrf

            {{-- NIS --}}
            <div class="mb-3">
                <label class="form-label fw-bold">
                    NIS 
                </label>
                <input type="text"
                       name="nis"
                       id="nis"
                       class="form-control"
                       required>
            </div>

            {{-- Nama --}}
            <div class="mb-3">
                <label class="form-label fw-bold">
                    Nama 
                </label>
                <input type="text"
                       name="nama"
                       id="nama"
                       class="form-control"
                       required>
            </div>

            {{-- Kelas --}}
            <div class="mb-4">
                <label class="form-label fw-bold">
                    Kelas 
                </label>
                <select name="kelas_id"
                        id="kelas_id"
                        class="form-select"
                        required>
                    <option value="">Pilih Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}">
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- ACTION --}}
            <div class="d-flex justify-content-between">
                <a href="{{ route('siswa.index') }}"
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
const nis   = document.getElementById('nis');
const nama  = document.getElementById('nama');
const kelas = document.getElementById('kelas_id');
const btn   = document.getElementById('btnSubmit');

// FUNGSI VALIDASI SEDERHANA
function validateForm() {
    const nisValid   = nis.value.trim() !== '';
    const namaValid  = nama.value.trim() !== '';
    const kelasValid = kelas.value !== '';

    btn.disabled = !(nisValid && namaValid && kelasValid);
}

// EVENT LISTENER
nis.addEventListener('input', validateForm);
nama.addEventListener('input', validateForm);
kelas.addEventListener('change', validateForm);
</script>
@endpush
