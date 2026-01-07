@extends('wali.layout')

@section('content')
<h4>Riwayat Nilai Siswa</h4>

<div class="alert alert-info">
    <strong>Tahun Ajar:</strong> {{ $tahunAjar->tahun }} <br>
    <strong>Semester:</strong> {{ ucfirst($semester) }}
</div>

@foreach ($mapel as $namaMapel => $nilaiMapel)
@php
    $materi = $nilaiMapel->groupBy(fn($n) => $n->materi->judul ?? 'Tanpa Materi');
@endphp

<div class="card mb-4">
    <div class="card-header fw-bold">
        {{ $namaMapel }}
    </div>

    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
            <thead class="table-secondary">
                <tr>
                    @foreach ($materi as $judul => $items)
                        <th colspan="2">{{ $judul }}</th>
                    @endforeach
                    <th rowspan="2">UTS</th>
                    <th rowspan="2">UAS</th>
                    <th rowspan="2">Rata-rata</th>
                </tr>
                <tr>
                    @foreach ($materi as $items)
                        <th>Tugas</th>
                        <th>UH</th>
                    @endforeach
                </tr>
            </thead>

            <tbody>
                <tr>
                    @php $total = 0; $count = 0; @endphp

                    @foreach ($materi as $items)
                        @php
                            $tugas = $items->where('jenis_nilai','tugas')->avg('nilai');
                            $uh    = $items->where('jenis_nilai','uh')->avg('nilai');
                        @endphp

                        <td>{{ $tugas ? round($tugas,1) : '-' }}</td>
                        <td>{{ $uh ? round($uh,1) : '-' }}</td>

                        @php
                            if($tugas){ $total += $tugas; $count++; }
                            if($uh){ $total += $uh; $count++; }
                        @endphp
                    @endforeach

                    @php
                        $uts = $nilaiMapel->where('jenis_nilai','uts')->avg('nilai');
                        $uas = $nilaiMapel->where('jenis_nilai','uas')->avg('nilai');
                    @endphp

                    <td>{{ $uts ? round($uts,1) : '-' }}</td>
                    <td>{{ $uas ? round($uas,1) : '-' }}</td>

                    @php
                        if($uts){ $total += $uts; $count++; }
                        if($uas){ $total += $uas; $count++; }
                        $rata = $count ? round($total / $count, 2) : '-';
                    @endphp

                    <td class="fw-bold">{{ $rata }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endforeach

<a href="{{ route('wali.nilai.riwayat') }}" class="btn btn-secondary">
    Kembali
</a>
@endsection
