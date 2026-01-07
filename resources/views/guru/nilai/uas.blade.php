@extends('guru.layout')

@section('content')
<h5>Nilai UAS – Semester {{ ucfirst($semester) }}</h5>

<form method="POST" action="{{ route('guru.nilai.uas.store',$mengajar) }}">
@csrf

<table class="table table-bordered">
<tr>
    <th>Nama</th>
    <th>UAS</th>
</tr>

@if($siswa->isEmpty())
<tr>
    <td colspan="2" class="text-center text-muted">
        Tidak ada siswa di kelas ini pada tahun ajar aktif
    </td>
</tr>
@else
@foreach($siswa as $s)
<tr>
    <td>{{ $s->nama }}</td>
    <td>
        <input type="number"
               name="uas[{{ $s->id }}]"
               value="{{ $nilai[$s->id]->nilai ?? '' }}"
               class="form-control">
    </td>
</tr>
@endforeach
@endif

</table>

<button class="btn btn-success">Simpan</button>
</form>
@endsection
