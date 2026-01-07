@extends('guru.layout')

@section('content')
<h4>Rekap Nilai</h4>
<p class="text-muted">
    {{ $mengajar->mapel->nama_mapel }} —
    Kelas {{ $mengajar->kelas->nama_kelas }}
</p>

<div class="alert alert-info">
    Tahun Ajar: <b>{{ tahunAjarAktif()->tahun }}</b> |
    Semester: <b>{{ ucfirst($semester) }}</b>
</div>

<div class="card">
<div class="card-body table-responsive">

<div class="mb-3">
    <a href="{{ route('guru.rekap.export.pdf', $mengajar) }}"
        class="btn btn-danger btn-sm">
        📄 Export PDF
    </a>

    <a href="{{ route('guru.rekap.export.csv', $mengajar) }}"
        class="btn btn-success btn-sm">
   📊 Export Excel (CSV)
    </a>
</div>

@php
    $terkunci = \App\Models\Nilai::where('mengajar_id', $mengajar->id)
        ->where('tahun_ajar_id', tahunAjarAktif()->id)
        ->where('semester', semesterAktif())
        ->where('status', 'terkunci')
        ->exists();
@endphp

@if($terkunci)
    <div class="alert alert-success">
        🔒 Nilai sudah dikunci
    </div>
@else
    <form method="POST"
          action="{{ route('guru.nilai.kunci', $mengajar) }}"
          onsubmit="return confirm('Yakin mengunci nilai? Setelah dikunci tidak bisa diedit.')">
        @csrf
        <button class="btn btn-danger btn-sm mb-3">
            🔒 Kunci Nilai Semester {{ ucfirst($semester) }}
        </button>
    </form>
@endif

<table class="table table-bordered align-middle">
<thead class="table-secondary">
<tr>
    <th rowspan="2">Nama Siswa</th>

    @foreach($materi as $m)
        <th colspan="2" class="text-center">
            {{ $m->judul }}
        </th>
    @endforeach

    <th rowspan="2">UTS</th>
    <th rowspan="2">UAS</th>

    <th rowspan="2">Rata-Rata</th>
    <th rowspan="2">Grade</th>
</tr>
<tr>
    @foreach($materi as $m)
        <th>Tugas</th>
        <th>UH</th>
    @endforeach
</tr>
</thead>

<tbody>
@foreach($siswa as $s)
<tr>
    <td>{{ $s->nama }}</td>

    @foreach($materi as $m)
        @php
            $nilaiSiswa = $nilai[$s->id] ?? collect();

            $tugas = $nilaiSiswa
                ->where('materi_id', $m->id)
                ->where('jenis_nilai', 'tugas')
                ->first()
                ->nilai ?? 0;

            $uh = $nilaiSiswa
                ->where('materi_id', $m->id)
                ->where('jenis_nilai', 'uh')
                ->first()
                ->nilai ?? 0;
            @endphp

        <td>{{ $tugas }}</td>
        <td>{{ $uh }}</td>
    @endforeach

    {{-- UTS --}}
    <td>
        {{ 
            optional(
                $nilai[$s->id] ?? collect()
        )->where('jenis_nilai','uts')->first()->nilai ?? 0 
        }}
    </td>

    {{-- UAS --}}
    <td>
        {{ 
            optional(
                $nilai[$s->id] ?? collect()
        )->where('jenis_nilai','uas')->first()->nilai ?? 0 
        }}
    </td>

    {{-- RATA-RATA --}}
    <td class="fw-bold">
        {{ $rekap[$s->id]['rata'] }}
    </td>

    {{-- GRADE --}}
    <td>
        <span class="badge 
            @if($rekap[$s->id]['grade']=='A') bg-success
            @elseif($rekap[$s->id]['grade']=='B') bg-primary
            @elseif($rekap[$s->id]['grade']=='C') bg-warning
            @elseif($rekap[$s->id]['grade']=='D') bg-danger
            @else bg-dark @endif">
            {{ $rekap[$s->id]['grade'] }}
        </span>
    </td>
</tr>
@endforeach
</tbody>
</table>

<a href="{{ route('guru.mengajar.show', $mengajar) }}"
   class="btn btn-secondary mt-2">
   ⬅ Kembali
</a>

</div>
</div>
@endsection
