@extends('admin.layout')

@section('content')
{{-- HEADER --}}
<h5 class="mb-2">Detail Arsip Nilai Akademik</h5>

{{-- INFO PERIODE --}}
<div class="card mb-3 border-0 shadow-sm">
    <div class="card-body py-2">
        <div class="row">
            <div class="col-md-4">
                <strong>Kelas:</strong> {{ $kelas_nama ?? '-' }}
            </div>
            <div class="col-md-4">
                <strong>Tahun Ajar:</strong> {{ $tahun_ajar_nama ?? '-' }}
            </div>
            <div class="col-md-4">
                <strong>Semester:</strong>
                @if($semester === 'ganjil')
                    <span class="badge bg-primary">Ganjil</span>
                @elseif($semester === 'genap')
                    <span class="badge bg-success">Genap</span>
                @endif
                <span class="badge bg-secondary ms-1">Arsip Resmi</span>
            </div>
        </div>
    </div>
</div>

{{-- TABLE NILAI PER SISWA --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-bordered align-middle mb-0">
            <thead class="text-center">
                <tr>
                    <th width="25%">Nama Siswa</th>
                    <th width="15%">Tugas</th>
                    <th width="15%">UH</th>
                    <th width="15%">UTS</th>
                    <th width="15%">UAS</th>
                    <th width="15%">Rata-rata</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekap as $r)
                <tr>
                    <td>{{ $r['nama_siswa'] }}</td>
                    <td class="text-center">{{ $r['tugas'] ?? '-' }}</td>
                    <td class="text-center">{{ $r['uh'] ?? '-' }}</td>
                    <td class="text-center">{{ $r['uts'] ?? '-' }}</td>
                    <td class="text-center">{{ $r['uas'] ?? '-' }}</td>
                    <td class="text-center fw-semibold">
                        {{ number_format($r['rata_rata'], 2) }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Tidak ada data nilai
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ACTION --}}
<div class="mt-3 d-flex justify-content-between">
    <div class="d-flex gap-2">
        <a href="{{ route('admin.arsip.export.pdf', [
            'kelas' => $kelas_id,
            'tahun' => $tahun_ajar_id,
            'semester' => $semester
        ]) }}" class="btn btn-danger btn-sm px-3">
            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
        </a>

        <a href="{{ route('admin.arsip.export.csv', [
            'kelas' => $kelas_id,
            'tahun' => $tahun_ajar_id,
            'semester' => $semester
        ]) }}" class="btn btn-success btn-sm px-3">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
        </a>
    </div>

    <a href="{{ route('admin.arsip.index') }}"
       class="btn btn-secondary btn-sm px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>
@endsection
