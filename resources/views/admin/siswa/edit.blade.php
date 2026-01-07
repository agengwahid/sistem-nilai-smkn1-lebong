@extends('admin.layout')

@section('content')
<h4 class="mb-3">Edit Siswa</h4>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST"
              action="{{ route('siswa.update', $siswa->id) }}"
              id="formEditSiswa">
            @csrf
            @method('PUT')

            {{-- NIS --}}
            <div class="mb-3">
                <label class="form-label fw-bold">
                    NIS <span class="text-danger">*</span>
                </label>
                <input type="text"
                       class="form-control"
                       value="{{ $siswa->nis }}"
                       readonly>
            </div>

            {{-- NAMA --}}
            <div class="mb-3">
                <label class="form-label fw-bold">
                    Nama <span class="text-danger">*</span>
                </label>
                <input type="text"
                       name="nama"
                       id="nama"
                       class="form-control"
                       value="{{ old('nama', $siswa->nama) }}"
                       required>
            </div>

            {{-- KELAS --}}
            <div class="mb-4">
                <label class="form-label fw-bold">
                    Kelas <span class="text-danger">*</span>
                </label>
                <select name="kelas_id"
                        id="kelas_id"
                        class="form-select"
                        required>
                    <option value="">Pilih Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}"
                            {{ old('kelas_id', $siswa->kelas_id) == $k->id ? 'selected' : '' }}>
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
                        id="btnUpdate"
                        class="btn btn-primary px-4">
                    Update
                </button>
            </div>

        </form>

    </div>
</div>
@endsection

@push('scripts')
<script>
const nama  = document.getElementById('nama');
const kelas = document.getElementById('kelas_id');
const btn   = document.getElementById('btnUpdate');

function validateEdit() {
    const namaValid  = nama.value.trim() !== '';
    const kelasValid = kelas.value !== '';
    btn.disabled = !(namaValid && kelasValid);
}

// Jalankan saat load (kalau data sudah valid → tombol aktif)
validateEdit();

nama.addEventListener('input', validateEdit);
kelas.addEventListener('change', validateEdit);
</script>
@endpush
