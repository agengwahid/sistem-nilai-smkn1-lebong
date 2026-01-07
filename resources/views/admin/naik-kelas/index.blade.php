@extends('admin.layout')

@section('content')
<h4 class="mb-3">Naik Kelas / Kelulusan</h4>

{{-- INFO TAHUN AJAR --}}
<div class="alert alert-info">
    Tahun Ajar Aktif:
    <strong>{{ $tahunAjar->tahun }}</strong>
    (Semester {{ ucfirst($tahunAjar->semester_aktif) }})
</div>

@if(session('ok'))
<div class="alert alert-success">
    {{ session('ok') }}
</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST"
              action="{{ route('admin.naik-kelas.proses') }}"
              id="formNaikKelas">
            @csrf

            {{-- KELAS ASAL --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Kelas Asal</label>
                <select name="kelas_asal"
                        id="kelas_asal"
                        class="form-control"
                        required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}"
                                data-tingkat="{{ $k->tingkat }}">
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- KELAS TUJUAN --}}
            <div class="mb-3" id="kelasTujuanBox">
                <label class="form-label fw-semibold">Kelas Tujuan</label>
                <select name="kelas_tujuan"
                        class="form-control">
                    <option value="">-- Pilih Kelas Tujuan --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}">
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- INFO LULUS --}}
            <div class="alert alert-warning d-none" id="infoLulus">
                Kelas XII akan diproses sebagai <strong>LULUS</strong>.
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit"
                        class="btn btn-success px-4">
                    Proses
                </button>
            </div>

        </form>

    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const kelasAsal = document.getElementById('kelas_asal');
    const kelasTujuanBox = document.getElementById('kelasTujuanBox');
    const infoLulus = document.getElementById('infoLulus');
    const form = document.getElementById('formNaikKelas');

    // TAMPILKAN LOGIKA KELAS XII
    kelasAsal.addEventListener('change', function () {
        const tingkat = this.options[this.selectedIndex]
                            ?.getAttribute('data-tingkat');

        if (tingkat === 'XII') {
            kelasTujuanBox.classList.add('d-none');
            infoLulus.classList.remove('d-none');
        } else {
            kelasTujuanBox.classList.remove('d-none');
            infoLulus.classList.add('d-none');
        }
    });

    // SWEETALERT KONFIRMASI
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        Swal.fire({
            title: 'Yakin diproses?',
            text: 'Siswa akan naik kelas atau diluluskan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, lanjutkan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

});
</script>
@endpush
