@extends('siswa.layout')

@section('content')
<h4>Riwayat Nilai</h4>

<div class="alert alert-info">
    <strong>Tahun Ajar:</strong> {{ $tahunAjar->tahun }} <br>
    <strong>Semester:</strong> {{ ucfirst($semester) }}
</div>

@foreach ($mapelGroup as $namaMapel => $nilaiMapel)

@php
    // ambil materi unik untuk mapel ini
    $materi = $nilaiMapel->pluck('materi')
                ->filter()
                ->unique('id')
                ->values();

    $uts = $nilaiMapel->where('jenis_nilai','uts')->first()?->nilai;
    $uas = $nilaiMapel->where('jenis_nilai','uas')->first()?->nilai;
@endphp

<div class="card mb-4">
<div class="card-header fw-bold">
    {{ $namaMapel }}
</div>

<div class="card-body table-responsive">
<table class="table table-bordered text-center align-middle">

<thead class="table-secondary">
<tr>
    @foreach ($materi as $m)
        <th colspan="2">{{ $m->judul }}</th>
    @endforeach
    <th rowspan="2">UTS</th>
    <th rowspan="2">UAS</th>
    <th rowspan="2">Rata-rata</th>
</tr>
<tr>
    @foreach ($materi as $m)
        <th>Tugas</th>
        <th>UH</th>
    @endforeach
</tr>
</thead>

<tbody>
<tr>
@php
    $total = 0;
    $count = 0;
@endphp

@foreach ($materi as $m)
    @php
        $tugas = $nilaiMapel->where('materi_id',$m->id)
                            ->where('jenis_nilai','tugas')
                            ->first()?->nilai;

        $uh = $nilaiMapel->where('materi_id',$m->id)
                         ->where('jenis_nilai','uh')
                         ->first()?->nilai;
    @endphp

    <td>{{ $tugas ?? '-' }}</td>
    <td>{{ $uh ?? '-' }}</td>

    @if($tugas !== null) @php $total += $tugas; $count++; @endphp @endif
    @if($uh !== null) @php $total += $uh; $count++; @endphp @endif
@endforeach

<td>
    {{ $uts ?? '-' }}
    @if($uts !== null) @php $total += $uts; $count++; @endphp @endif
</td>

<td>
    {{ $uas ?? '-' }}
    @if($uas !== null) @php $total += $uas; $count++; @endphp @endif
</td>

<td class="fw-bold">
    {{ $count ? round($total / $count, 2) : 0 }}
</td>
</tr>
</tbody>

</table>
</div>
</div>

@endforeach

<a href="{{ route('siswa.nilai.riwayat') }}" class="btn btn-secondary">
    Kembali
</a>
@endsection
