@extends('guru.layout')

@section('content')
<h4>Detail Kelas Wali</h4>

<div class="card p-3 mb-3">
    <p><strong>Kelas:</strong> {{ $kelas->nama_kelas }}</p>
    <p><strong>Tahun Ajar:</strong> {{ $tahunAjar->tahun }}</p>
    <p><strong>Semester:</strong> {{ ucfirst($semester) }}</p>
</div>

<div class="card p-3">
    <h6>Daftar Siswa</h6>

    <table class="table table-sm table-bordered mt-2">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>NIS</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($siswa ?? [] as $i => $s)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $s->nama }}</td>
                    <td>{{ $s->nis }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">
                        Tidak ada siswa di kelas ini
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('wali.rekap.kelas', $kelas->id) }}"
       class="btn btn-success mt-2">
        Rekap Nilai Kelas
    </a>
</div>
@endsection
