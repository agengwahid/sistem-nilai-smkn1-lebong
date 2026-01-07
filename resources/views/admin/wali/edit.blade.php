@extends('admin.layout')

@section('content')
<h4 class="mb-3">Edit Wali Siswa</h4>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST"
              action="{{ route('admin.wali-siswa.update', $wali_siswa->id) }}"
              id="formEditWali">
            @csrf
            @method('PUT')

            {{-- NAMA --}}
            <div class="mb-3">
                <label class="form-label fw-bold">
                    Nama Wali 
                </label>
                <input type="text"
                       name="nama"
                       id="nama"
                       class="form-control"
                       value="{{ old('nama', $wali_siswa->nama) }}"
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
                    @foreach($siswa as $s)
                        <option value="{{ $s->id }}"
                            {{ old('siswa_id', $wali_siswa->siswa_id) == $s->id ? 'selected' : '' }}>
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
                        id="btnUpdate"
                        class="btn btn-primary px-4">
                    Simpan
                </button>
            </div>

        </form>

    </div>
</div>
@endsection

@push('scripts')
<script>
const nama  = document.getElementById('nama');
const siswa = document.getElementById('siswa_id');
const btn   = document.getElementById('btnUpdate');

function validateEditWali() {
    btn.disabled = !(nama.value.trim() !== '' && siswa.value !== '');
}

validateEditWali();
nama.addEventListener('input', validateEditWali);
siswa.addEventListener('change', validateEditWali);
</script>
@endpush
