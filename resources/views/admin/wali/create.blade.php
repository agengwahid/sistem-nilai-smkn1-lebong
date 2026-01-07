@extends('admin.layout')

@section('content')
<h4 class="mb-3">Tambah Wali Siswa</h4>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST"
              action="{{ route('admin.wali-siswa.store') }}"
              id="formWali">
            @csrf

            {{-- NAMA --}}
            <div class="mb-3">
                <label class="form-label fw-bold">
                    Nama Wali 
                </label>
                <input type="text"
                       name="nama"
                       id="nama"
                       class="form-control"
                       required>
            </div>

            {{-- USERNAME --}}
            <div class="mb-3">
                <label class="form-label fw-bold">
                    Username 
                </label>
                <input type="text"
                       name="username"
                       id="username"
                       class="form-control"
                       required>
            </div>

            {{-- SISWA --}}
            <div class="mb-4">
                <label class="form-label fw-bold">
                    Siswa 
                </label>
                <select name="siswa_id"
                        id="siswa_id"
                        class="form-select"
                        required>
                    <option value="">Pilih Siswa</option>
                    @foreach($siswa as $s)
                        <option value="{{ $s->id }}">
                            {{ $s->nama }} ({{ $s->nis }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- ACTION --}}
            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.wali-siswa.index') }}"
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
const nama     = document.getElementById('nama');
const username = document.getElementById('username');
const siswa    = document.getElementById('siswa_id');
const btn      = document.getElementById('btnSubmit');

function validateWali() {
    btn.disabled = !(
        nama.value.trim() !== '' &&
        username.value.trim() !== '' &&
        siswa.value !== ''
    );
}

nama.addEventListener('input', validateWali);
username.addEventListener('input', validateWali);
siswa.addEventListener('change', validateWali);
</script>
@endpush
