@extends('admin.layout')

@section('content')
<div class="container-fluid">

    {{-- ================= WELCOME / HERO ================= --}}
    <div class="card border-0 shadow-sm mb-4"
         style="background: linear-gradient(135deg, #2563eb, #1e40af); color:white;">
        <div class="card-body py-4 px-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h4 class="fw-semibold mb-1">Selamat Datang 👋</h4>
                    <h2 class="fw-bold mb-1">
                        {{ auth()->user()->nama ?? 'Administrator' }}
                    </h2>
                    <small class="opacity-75">
                        Sistem Pengolahan Nilai Akademik SMKN 1 Lebong
                    </small>
                </div>

                <div class="text-end mt-3 mt-md-0">
                    <div class="fw-semibold">
                        Tahun Ajar {{ $tahunAjar->tahun }}
                    </div>
                    <small class="opacity-75">
                        Semester {{ ucfirst($semester) }}
                    </small>
                </div>
            </div>

        </div>
    </div>

    {{-- ================= STATISTIK UTAMA ================= --}}
    {{-- (TETAP: angka global sistem) --}}
    <div class="row g-4 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 fs-4">
                        👨‍🏫
                    </div>
                    <div>
                        <small class="text-muted">Total Guru</small>
                        <h4 class="fw-bold mb-0">{{ $totalGuru }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 fs-4">
                        🎓
                    </div>
                    <div>
                        <small class="text-muted">Total Siswa</small>
                        <h4 class="fw-bold mb-0">{{ $totalSiswa }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 fs-4">
                        🏫
                    </div>
                    <div>
                        <small class="text-muted">Total Kelas</small>
                        <h4 class="fw-bold mb-0">{{ $totalKelas }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 fs-4">
                        📚
                    </div>
                    <div>
                        <small class="text-muted">Mata Pelajaran</small>
                        <h4 class="fw-bold mb-0">{{ $totalMapel }}</h4>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ================= INFORMASI AKADEMIK ================= --}}
    {{-- (DIGANTI ISI: fokus STATUS & KONDISI, bukan angka duplikat) --}}
    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Informasi Akademik</h6>

                    <table class="table table-sm mb-0">
                        <tr>
                            <td>Tahun Ajar Aktif</td>
                            <td class="text-end fw-semibold">{{ $tahunAjar->tahun }}</td>
                        </tr>
                        <tr>
                            <td>Semester Aktif</td>
                            <td class="text-end fw-semibold">{{ ucfirst($semester) }}</td>
                        </tr>
                        <tr>
                            <td>Fokus Sistem</td>
                            <td class="text-end fw-semibold">
                                Pengelolaan Nilai & Arsip Akademik
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- ================= RINGKASAN NILAI ================= --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-semibold mb-4">Ringkasan Nilai Akademik</h6>

                    <div class="row text-center">
                        <div class="col">
                            <small class="text-muted">Rata-rata</small>
                            <h4 class="fw-bold">
                                {{ number_format($rataRataNilai, 2) }}
                            </h4>
                        </div>
                        <div class="col">
                            <small class="text-muted">Tertinggi</small>
                            <h4 class="fw-bold text-success">
                                {{ $nilaiTertinggi }}
                            </h4>
                        </div>
                        <div class="col">
                            <small class="text-muted">Terendah</small>
                            <h4 class="fw-bold text-danger">
                                {{ $nilaiTerendah }}
                            </h4>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- ================= STATUS SISTEM ================= --}}
    {{-- (DIGANTI ISI: STATUS PROSES, bukan hitungan ulang) --}}
    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Status Sistem Akademik</h6>

                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item d-flex justify-content-between">
                            Input Nilai Guru
                            <span class="fw-semibold">
                                {{ $nilaiTertinggi > 0 ? 'Aktif' : 'Belum Aktif' }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            Rekap Nilai Semester
                            <span class="fw-semibold">
                                {{ $nilaiTertinggi > 0 ? 'Tersedia' : 'Belum Tersedia' }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            Arsip Nilai Akademik
                            <span class="fw-semibold">
                                {{ $nilaiTertinggi > 0 ? 'Siap Digunakan' : 'Belum Ada Data' }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            Stabilitas Sistem
                            <span class="fw-semibold">Normal</span>
                        </li>
                    </ul>

                </div>
            </div>
        </div>

        {{-- ================= AKSI CEPAT ================= --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Aksi Cepat</h6>

                    <div class="d-grid gap-2">
                        <a href="/admin/guru" class="btn btn-primary btn-sm">
                            Kelola Data Guru
                        </a>
                        <a href="/admin/siswa" class="btn btn-primary btn-sm">
                            Kelola Data Siswa
                        </a>
                        <a href="/admin/kelas" class="btn btn-primary btn-sm">
                            Kelola Data Kelas
                        </a>
                        <a href="/admin/arsip-nilai" class="btn btn-primary btn-sm">
                            Arsip Nilai Akademik
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>
@endsection
