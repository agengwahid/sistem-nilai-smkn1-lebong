@extends('admin.layout')

@section('content')
<h4 class="mb-3">Edit Guru</h4>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST" action="{{ route('guru.update', $guru->id) }}" id="formEditGuru">
            @csrf
            @method('PUT')

            {{-- NIP --}}
            <div class="mb-3">
                <label class="form-label">Nomor Identitas</label>
                <input type="text"
                       class="form-control"
                       value="{{ $guru->nip }}"
                       readonly>
            </div>

            {{-- Nama --}}
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       value="{{ old('nama', $guru->nama) }}"
                       required>
            </div>

            {{-- No HP --}}
            <div class="mb-4">
                <label class="form-label">No HP</label>
                <input type="text"
                       name="no_hp"
                       id="no_hp"
                       class="form-control"
                       value="{{ old('no_hp', $guru->no_hp) }}"
                       placeholder="08xxxxxxxxxx">

                <div class="invalid-feedback">
                    Format salah
                </div>
            </div>

            {{-- ACTION --}}
            <div class="d-flex justify-content-between">
                <a href="{{ route('guru.index') }}"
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
const noHp = document.getElementById('no_hp');
const btn = document.getElementById('btnUpdate');

// Validasi No HP Indonesia
noHp.addEventListener('input', function () {
    const valid = /^08[0-9]{8,11}$/.test(this.value) || this.value === '';

    this.classList.toggle('is-invalid', !valid);
    btn.disabled = !valid;
});
</script>
@endpush
