@extends('guru.layout')

@section('content')

{{-- ================= HEADER ================= --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Edit Nilai Materi</h4>
        <small class="text-muted">
            {{ $mengajar->mapel->nama_mapel }} —
            Kelas {{ $mengajar->kelas->nama_kelas }}
        </small>
    </div>

    <a href="{{ route('guru.mengajar.show', $mengajar) }}"
       class="btn btn-secondary btn-sm">
        ← Kembali
    </a>
</div>

<hr>

{{-- ================= INFO MATERI ================= --}}
<div class="card mb-3 shadow-sm">
    <div class="card-body">
        <h5 class="fw-bold mb-1">{{ $materi->judul }}</h5>

        @if($materi->deskripsi)
            <p class="text-muted mb-0">
                {{ $materi->deskripsi }}
            </p>
        @endif
    </div>
</div>

{{-- ================= ALERT ================= --}}
@if(session('ok'))
<div class="alert alert-success">
    {{ session('ok') }}
</div>
@endif

{{-- ================= FORM NILAI ================= --}}
<div class="card shadow-sm">
<div class="card-body">

<form method="POST"
      action="{{ route('guru.nilai.materi.update', $materi) }}">
@csrf
@method('PUT')

<div class="table-responsive">
<table class="table table-bordered align-middle">
<thead class="table-secondary">
<tr>
    <th width="40">No</th>
    <th>Nama Siswa</th>
    <th width="120">Tugas</th>
    <th width="120">UH</th>
</tr>
</thead>

<tbody>
@foreach($siswa as $i => $s)
<tr>
<td>{{ $i + 1 }}</td>
<td>{{ $s->nama }}</td>

{{-- NILAI TUGAS --}}
<td>
<input type="number"
       name="nilai[{{ $s->id }}][tugas]"
       class="form-control"
       min="0" max="100"
       placeholder="0–100"
       value="{{ optional($nilai->get($s->id.'-tugas'))->nilai }}">
</td>

{{-- NILAI UH --}}
<td>
<input type="number"
       name="nilai[{{ $s->id }}][uh]"
       class="form-control"
       min="0" max="100"
       placeholder="0–100"
       value="{{ optional($nilai->get($s->id.'-uh'))->nilai }}">
</td>
</tr>
@endforeach
</tbody>
</table>
</div>

<div class="alert alert-warning small">
    <strong>Perhatian:</strong><br>
    Nilai yang dikosongkan akan <b>dianggap 0</b>.
    Isi nilai secara eksplisit jika diperlukan.
</div>

{{-- ================= CATATAN UX ================= --}}
<div class="alert alert-info small mt-3">
    <strong>Catatan Pengisian:</strong>
    <ul class="mb-0">
        <li>Isi <strong>0</strong> jika siswa tidak mengerjakan.</li>
        <li>Kosongkan jika nilai belum diberikan.</li>
        <li>Nilai kosong tidak akan dihitung dalam rekap.</li>
    </ul>
</div>

{{-- ================= BUTTON ================= --}}
<div class="d-flex justify-content-end gap-2">
    <button type="submit" class="btn btn-primary">
        💾 Simpan Perubahan
    </button>
</div>

</form>

</div>
</div>

@endsection
