@extends('wali.layout')

@section('content')
<h4>Riwayat Nilai</h4>

<table class="table table-bordered">
<tr>
<th>Tahun Ajar</th><th>Semester</th><th>Aksi</th>
</tr>
@foreach($riwayat as $r)
<tr>
<td>{{ $r->tahunAjar->tahun }}</td>
<td>{{ ucfirst($r->semester) }}</td>
<td>
<a href="{{ route('wali.nilai.riwayat.detail',[$r->tahun_ajar_id,$r->semester]) }}"
   class="btn btn-sm btn-primary">
   Lihat
</a>
</td>
</tr>
@endforeach
</table>
@endsection
