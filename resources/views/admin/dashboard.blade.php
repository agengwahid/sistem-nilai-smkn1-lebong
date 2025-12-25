@extends('admin.layout')

@section('content')
<h4 class="mb-4">Dashboard Admin</h4>

<div class="row">
    <div class="col-md-3">
        <div class="card text-center p-3">
            <h6>Total Guru</h6>
            <h3>{{ \App\Models\Guru::count() }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3">
            <h6>Total Siswa</h6>
            <h3>{{ \App\Models\Siswa::count() }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3">
            <h6>Total Kelas</h6>
            <h3>{{ \App\Models\Kelas::count() }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3">
            <h6>Total Mapel</h6>
            <h3>{{ \App\Models\Mapel::count() }}</h3>
        </div>
    </div>
</div>
@endsection
