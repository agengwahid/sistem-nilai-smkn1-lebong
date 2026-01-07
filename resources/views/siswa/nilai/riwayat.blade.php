@extends('siswa.layout')

@section('content')
<h4>Riwayat Nilai</h4>

<table class="table table-bordered">
    <thead class="table-secondary">
        <tr>
            <th>No</th>
            <th>Kelas</th>
            <th>Tahun Ajar</th>
            <th>Semester</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($riwayat as $i => $r)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ auth()->user()->siswa->kelas->nama_kelas }}</td>
            <td>{{ $r->tahunAjar->tahun }}</td>
            <td>{{ ucfirst($r->semester) }}</td>
            <td>
                <a href="{{ route('siswa.nilai.riwayat.detail', [$r->tahun_ajar_id, $r->semester]) }}"
                   class="btn btn-sm btn-primary">
                    Lihat Detail
                </a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center text-muted">
                Belum ada riwayat nilai
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
