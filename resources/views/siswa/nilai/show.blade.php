@extends('siswa.layout')

@section('content')
<h4>Detail Nilai</h4>

<div class="alert alert-info">
    <strong>Mata Pelajaran:</strong> {{ $mengajar->mapel->nama_mapel }} <br>
    <strong>Semester:</strong> {{ ucfirst($semester) }} <br>
    <strong>Tahun Ajar:</strong> {{ $tahunAjar->tahun }}
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-sm text-center align-middle">
            <thead class="table-secondary">
                <tr>
                    {{-- Header Materi --}}
                    @foreach ($materi as $m)
                        <th colspan="2">{{ $m->judul }}</th>
                    @endforeach
                    <th>UTS</th>
                    <th>UAS</th>
                    <th>Rata-rata</th>
                </tr>
                <tr>
                    {{-- Sub header --}}
                    @foreach ($materi as $m)
                        <th>Tugas</th>
                        <th>UH</th>
                    @endforeach
                    <th></th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    @php
                        $total = 0;
                        $count = 0;
                    @endphp

                    {{-- NILAI PER MATERI --}}
                    @foreach ($materi as $m)
                        @php
                            $tugas = optional(
                                $nilai->where('materi_id', $m->id)
                                      ->where('jenis_nilai', 'tugas')
                                      ->first()
                            )->nilai;

                            $uh = optional(
                                $nilai->where('materi_id', $m->id)
                                      ->where('jenis_nilai', 'uh')
                                      ->first()
                            )->nilai;
                        @endphp

                        <td>
                            {{ $tugas ?? '-' }}
                            @if($tugas !== null)
                                @php $total += $tugas; $count++; @endphp
                            @endif
                        </td>

                        <td>
                            {{ $uh ?? '-' }}
                            @if($uh !== null)
                                @php $total += $uh; $count++; @endphp
                            @endif
                        </td>
                    @endforeach

                    {{-- UTS --}}
                    @php
                        $uts = optional(
                            $nilai->where('jenis_nilai', 'uts')->first()
                        )->nilai;
                    @endphp
                    <td>
                        {{ $uts ?? '-' }}
                        @if($uts !== null)
                            @php $total += $uts; $count++; @endphp
                        @endif
                    </td>

                    {{-- UAS --}}
                    @php
                        $uas = optional(
                            $nilai->where('jenis_nilai', 'uas')->first()
                        )->nilai;
                    @endphp
                    <td>
                        {{ $uas ?? '-' }}
                        @if($uas !== null)
                            @php $total += $uas; $count++; @endphp
                        @endif
                    </td>

                    {{-- RATA-RATA --}}
                    <td class="fw-bold table-light">
                        {{ $count ? round($total / $count, 2) : 0 }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<a href="{{ route('siswa.nilai.index') }}" class="btn btn-secondary mt-3">
    Kembali
</a>
@endsection
