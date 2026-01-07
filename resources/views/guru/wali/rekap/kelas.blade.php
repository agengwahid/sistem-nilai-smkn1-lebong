@extends('guru.layout')

@section('content')
<h4>Rekap Nilai Kelas (Wali Kelas)</h4>

<div class="card p-3 mb-3">
    <p class="mb-1"><strong>Kelas:</strong> {{ $kelas->nama_kelas }}</p>
    <p class="mb-1"><strong>Tahun Ajar:</strong> {{ $tahunAjar->tahun }}</p>
    <p class="mb-0"><strong>Semester:</strong> {{ ucfirst($semester) }}</p>
</div>

<div class="mb-3">
    <a href="{{ route('wali.rekap.export.pdf', $kelas->id) }}"
    class="btn btn-danger mb-3">
        🧾 Export PDF
    </a>
</div>

<div class="card p-3">
    <table class="table table-bordered table-sm">
        <thead>
        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            @foreach ($kelas->mengajar as $m)
                <th>{{ $m->mapel->nama_mapel }}</th>
            @endforeach
            <th>Rata-rata</th>
            <th>Predikat</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($siswa as $i => $s)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $s->nama }}</td>

            @foreach ($kelas->mengajar as $m)
                <td>
                    {{ $rekap[$s->id]['mapel'][$m->mapel->nama_mapel] ?? 0 }}
                </td>
            @endforeach

            <td>{{ $rekap[$s->id]['rata'] }}</td>
            <td><strong>{{ $rekap[$s->id]['predikat'] }}</strong></td>
        </tr>
        @endforeach
        </tbody>
    </table>

    <a href="{{ route('wali.kelas.detail', $kelas->id) }}"
       class="btn btn-secondary mt-2">
        ← Kembali ke Detail Kelas
    </a>
</div>
@endsection
