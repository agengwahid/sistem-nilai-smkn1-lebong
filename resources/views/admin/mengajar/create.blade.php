@extends('admin.layout')

@section('content')
<h4 class="mb-3">Tambah Penugasan Mengajar</h4>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST"
              action="{{ route('mengajar.store') }}"
              id="formMengajar">
            @csrf

            {{-- GURU --}}
            <div class="mb-3">
                <label class="form-label fw-bold">
                    Guru 
                </label>
                <select name="guru_id"
                        id="guru_id"
                        class="form-select"
                        required>
                    <option value="">Pilih Guru</option>
                    @foreach($guru as $g)
                        <option value="{{ $g->id }}">
                            {{ $g->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- KELAS --}}
            <div class="mb-3">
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

            {{-- MAPEL --}}
            <div class="mb-4">
                <label class="form-label fw-bold">
                    Mata Pelajaran 
                </label>
                <select name="mapel_id"
                        id="mapel_id"
                        class="form-select"
                        required>
                    <option value="">Pilih Mapel</option>
                    @foreach($mapel as $m)
                        <option value="{{ $m->id }}">
                            {{ $m->nama_mapel }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- TAHUN AJAR (HIDDEN) --}}
            <input type="hidden"
                   name="tahun_ajar_id"
                   value="{{ $tahun->id }}">

            {{-- ACTION --}}
            <div class="d-flex justify-content-between">
                <a href="{{ route('mengajar.index') }}"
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
const guru  = document.getElementById('guru_id');
const kelas = document.getElementById('kelas_id');
const mapel = document.getElementById('mapel_id');
const btn   = document.getElementById('btnSubmit');

function validateMengajar() {
    btn.disabled = !(
        guru.value !== '' &&
        kelas.value !== '' &&
        mapel.value !== ''
    );
}

guru.addEventListener('change', validateMengajar);
kelas.addEventListener('change', validateMengajar);
mapel.addEventListener('change', validateMengajar);
</script>
@endpush
