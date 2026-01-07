@extends('admin.layout')

@section('content')
<h4 class="mb-3">Tambah Guru</h4>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST" action="{{ route('guru.store') }}" id="formGuru">
            @csrf

            {{-- NIP --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Nomor Identitas Guru</label>
                <input type="text"
                       name="nip"
                       id="nip"
                       class="form-control"
                       required>

                <div class="invalid-feedback">
                    Nomor identitas minimal 5 karakter.
                </div>
            </div>

            {{-- Nama --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       required>
            </div>

            {{-- Username --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Username</label>
                <input type="text"
                       name="username"
                       id="username"
                       class="form-control"
                       readonly>

            </div>

            {{-- No HP --}}
            <div class="mb-4">
                <label class="form-label fw-semibold">No HP</label>
                <input type="text"
                       name="no_hp"
                       id="no_hp"
                       class="form-control"
                       placeholder="08xxxxxxxxxx">

                <div class="invalid-feedback">
                    Format No HP tidak valid (gunakan 08xxxxxxxx).
                </div>
            </div>

            {{-- ACTION BUTTON --}}
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('guru.index') }}" class="btn btn-secondary px-4">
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
document.addEventListener('DOMContentLoaded', function () {

    const nip = document.getElementById('nip');
    const username = document.getElementById('username');
    const noHp = document.getElementById('no_hp');
    const submitBtn = document.getElementById('btnSubmit');

    // NIP -> Username + Validasi
    nip.addEventListener('input', function () {
        const value = this.value.trim();

        username.value = value;

        if (value.length < 5) {
            nip.classList.add('is-invalid');
            submitBtn.disabled = true;
        } else {
            nip.classList.remove('is-invalid');
            submitBtn.disabled = false;
        }
    });

    // Validasi No HP Indonesia
    noHp.addEventListener('input', function () {
        const polaHP = /^08[0-9]{8,11}$/;

        if (this.value !== '' && !polaHP.test(this.value)) {
            this.classList.add('is-invalid');
            submitBtn.disabled = true;
        } else {
            this.classList.remove('is-invalid');
            submitBtn.disabled = false;
        }
    });

});
</script>
@endpush
