@extends('guru.layout')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Dashboard Guru</h3>
        <span class="text-muted">
            Tahun Ajar {{ $tahunAjar->tahun }} • Semester {{ ucfirst($semester) }}
        </span>
    </div>

    {{-- WELCOME --}}
    <div class="card border-0 shadow-sm mb-4"
         style="background: linear-gradient(135deg, #2563eb, #1e40af); color:white;">
        <div class="card-body py-4">
            <h5 class="mb-1">Selamat Datang 👋</h5>
            <h3 class="fw-bold mb-1">{{ auth()->user()->guru->nama }}</h3>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 fs-4">
                        📚
                    </div>
                    <div>
                        <small class="text-muted">Kelas / Mapel Diampu</small>
                        <h4 class="fw-bold mb-0">{{ $totalMengajar }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3 fs-4">
                        👨‍🏫
                    </div>
                    <div>
                        <small class="text-muted">Status Wali Kelas</small>
                        <h6 class="fw-bold mb-0">
                            {{ $kelasWali ? 'Wali Kelas '.$kelasWali->nama_kelas : 'Bukan Wali Kelas' }}
                        </h6>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3 fs-4">
                        📅
                    </div>
                    <div>
                        <small class="text-muted">Tahun Ajar Aktif</small>
                        <h6 class="fw-bold mb-0">
                            {{ $tahunAjar->tahun }} ({{ ucfirst($semester) }})
                        </h6>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- AKSI CEPAT --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-4">Aksi Cepat</h5>

            <div class="row g-3">

                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('guru.mengajar.index') }}"
                       class="text-decoration-none">
                        <div class="card h-100 border-0 shadow-sm hover-shadow">
                            <div class="card-body">
                                <div class="fs-2 mb-2">📘</div>
                                <h6 class="fw-bold">Daftar Mengajar</h6>
                                <small class="text-muted">
                                    Lihat kelas dan mata pelajaran yang diampu
                                </small>
                            </div>
                        </div>
                    </a>
                </div>

                @if ($kelasWali)
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('wali.rekap.kelas', $kelasWali->id) }}"
                       class="text-decoration-none">
                        <div class="card h-100 border-0 shadow-sm hover-shadow">
                            <div class="card-body">
                                <div class="fs-2 mb-2">📊</div>
                                <h6 class="fw-bold">Rekap Nilai Kelas</h6>
                                <small class="text-muted">
                                    Lihat rekap nilai seluruh siswa kelas wali
                                </small>
                            </div>
                        </div>
                    </a>
                </div>
                @endif

            </div>
        </div>
    </div>

</div>
@endsection
