@extends('admin.layout')

@section('content')
<h4 class="mb-3">Tambah Kelas</h4>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST" action="{{ route('kelas.store') }}" id="formKelas">
            @csrf

            {{-- NAMA KELAS --}}
            <div class="mb-3">
                <label class="form-label fw-bold">
                    Nama Kelas 
                </label>
                <input type="text"
                       name="nama_kelas"
                       id="nama_kelas"
                       class="form-control"
                       required>
            </div>

            {{-- TINGKAT --}}
            <div class="mb-3">
                <label class="form-label fw-bold">
                    Tingkat 
                </label>
                <select name="tingkat"
                        id="tingkat"
                        class="form-select"
                        required>
                    <option value="">Pilih Tingkat</option>
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                    <option value="XII">XII</option>
                </select>
            </div>

            {{-- WALI KELAS --}}
            <div class="mb-4">
                <label class="form-label fw-bold">Wali Kelas</label>
                <select name="wali_kelas_id"
                        class="form-select">
                    <option value="">Pilih Guru</option>
                    @foreach($guru as $g)
                        <option value="{{ $g->id }}">
                            {{ $g->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- ACTION --}}
            <div class="d-flex justify-content-between">
                <a href="{{ route('kelas.index') }}"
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
const namaKelas = document.getElementById('nama_kelas');
const tingkat   = document.getElementById('tingkat');
const btn       = document.getElementById('btnSubmit');

function validateKelas() {
    btn.disabled = !(namaKelas.value.trim() !== '' && tingkat.value !== '');
}

namaKelas.addEventListener('input', validateKelas);
tingkat.addEventListener('change', validateKelas);
</script>
@endpush
