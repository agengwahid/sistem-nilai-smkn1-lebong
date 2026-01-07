@extends('guru.layout')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h3 class="fw-bold mb-1">Daftar Mengajar</h3>
            <div class="text-muted">
                Tahun Ajar <strong>{{ $tahunAjar->tahun }}</strong> •
                Semester <strong>{{ ucfirst($semester) }}</strong>
            </div>
        </div>
    </div>

    {{-- FILTER BAR --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="form-label small text-muted">Tingkat Kelas</label>
                    <select name="tingkat" class="form-select">
                        <option value="">Semua Tingkat</option>
                        <option value="X"  {{ request('tingkat')=='X' ? 'selected' : '' }}>Kelas X</option>
                        <option value="XI" {{ request('tingkat')=='XI' ? 'selected' : '' }}>Kelas XI</option>
                        <option value="XII"{{ request('tingkat')=='XII' ? 'selected' : '' }}>Kelas XII</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small text-muted">Mata Pelajaran</label>
                    <select name="mapel" class="form-select">
                        <option value="">Semua Mapel</option>
                        @foreach($mapel as $m)
                            <option value="{{ $m->id }}"
                                {{ request('mapel') == $m->id ? 'selected' : '' }}>
                                {{ $m->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary">
                        Terapkan
                    </button>
                </div>

                <div class="col-md-2 d-grid">
                    <a href="{{ route('guru.mengajar.index') }}"
                    class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- LIST --}}
    @if($mengajar->isEmpty())
        <div class="alert alert-warning shadow-sm">
            <strong>Data tidak ditemukan.</strong><br>
            Tidak ada kelas yang sesuai dengan filter.
        </div>
    @else

    <div class="row g-4">
    @foreach($mengajar as $m)
    <div class="col-md-4">

        <div class="card border-0 shadow-sm h-100 kelas-card">

            <div class="kelas-strip"></div>

            <div class="card-body d-flex flex-column">

                {{-- MAPEL --}}
                <h5 class="fw-bold mb-1">
                    📘 {{ $m->mapel->nama_mapel }}
                </h5>

                {{-- KELAS --}}
                <div class="text-muted mb-2">
                    Kelas {{ $m->kelas->nama_kelas }}
                    <span class="badge tingkat-badge ms-2">
                        {{ $m->kelas->tingkat }}
                    </span>
                </div>

                {{-- INFO --}}
                <div class="small text-muted mb-4">
                    Tahun Ajar {{ $m->tahunAjar->tahun }}
                </div>

                {{-- PUSH BUTTON KE BAWAH --}}
                <div class="mt-auto">
                    <a href="{{ route('guru.mengajar.show', $m) }}"
                    class="btn btn-primary w-100">
                        Masuk Kelas
                    </a>
                </div>

            </div>
        </div>
    </div>
    @endforeach
    </div>

    @endif

</div>
@endsection
