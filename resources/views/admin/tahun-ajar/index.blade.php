@extends('admin.layout')

@section('content')
<h4>Tahun Ajar</h4>

<a href="{{ route('admin.tahun-ajar.create') }}"
   class="btn btn-primary btn-sm mb-3">
   + Tambah Tahun Ajar
</a>

<table class="table table-bordered">
<tr class="table-secondary">
    <th>Tahun</th>
    <th>Semester Aktif</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

@foreach($tahunAjar as $ta)
<tr>
<td>{{ $ta->tahun }}</td>
<td>{{ ucfirst($ta->semester_aktif) }}</td>
<td>
    @if($ta->aktif)
        <span class="badge bg-success">AKTIF</span>
    @else
        <span class="badge bg-secondary">ARSIP</span>
    @endif
</td>
<td>
    <a href="{{ route('admin.tahun-ajar.edit',$ta) }}"
       class="btn btn-warning btn-sm">✏️</a>

    @if(!$ta->aktif)
    <form method="POST"
      action="{{ route('admin.tahun-ajar.aktifkan',$ta->id) }}"
      class="d-inline">
    @csrf
    @method('PUT')

    <button class="btn btn-success btn-sm">
        Aktifkan
    </button>
</form>

    @endif
</td>
</tr>
@endforeach
</table>
@endsection
