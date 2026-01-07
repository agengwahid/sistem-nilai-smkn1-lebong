@extends('admin.layout')

@section('content')
<h4 class="mb-3">Edit Kelas</h4>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST"
              action="{{ route('kelas.update', $kelas) }}"
              id="formEditKelas">
            @csrf
            @method('PUT')

            {{-- NAMA KELAS --}}
            <div class="mb-3">
                <label class="form-label fw-bold">
                    Nama Kelas
                </label>
                <input type="text"
                       name="nama_kelas"
                       id="nama_kelas"
                       class="form-control"
                       value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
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
                    <option value="X" {{ old('tingkat', $kelas->tingkat) == 'X' ? 'selected' : '' }}>X</option>
                    <option value="XI" {{ old('tingkat', $kelas->tingkat) == 'XI' ? 'selected' : '' }}>XI</option>
                    <option value="XII" {{ old('tingkat', $kelas->tingkat) == 'XII' ? 'selected' : '' }}>XII</option>
                </select>
            </div>

            {{-- WALI KELAS --}}
            <div class="mb-4">
                <label class="form-label fw-bold">Wali Kelas</label>
                <select name="wali_kelas_id"
                        class="form-select">
                    <option value="">Pilih Guru</option>
                    @foreach($guru as $g)
                        <option value="{{ $g->id }}"
                            {{ old('wali_kelas_id', $kelas->wali_kelas_id) == $g->id ? 'selected' : '' }}>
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
const namaKelas = document.getElementById('nama_kelas');
const tingkat   = document.getElementById('tingkat');
const btn       = document.getElementById('btnUpdate');

function validateEditKelas() {
    btn.disabled = !(namaKelas.value.trim() !== '' && tingkat.value !== '');
}

validateEditKelas();
namaKelas.addEventListener('input', validateEditKelas);
tingkat.addEventListener('change', validateEditKelas);
</script>
@endpush
