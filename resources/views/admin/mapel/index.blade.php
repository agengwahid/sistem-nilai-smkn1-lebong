@extends('admin.layout')

@section('content')
<h4 class="mb-3">Data Mata Pelajaran</h4>

@if(session('ok'))
<div class="alert alert-success">
    {{ session('ok') }}
</div>
@endif

{{-- HEADER ACTION --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('mapel.create') }}"
       class="btn btn-primary btn-sm px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Mapel
    </a>

    <input type="text"
           id="searchMapel"
           class="form-control form-control-sm w-25"
           placeholder="🔍 Cari Mata Pelajaran">
</div>

{{-- TABLE --}}
<table class="table table-bordered align-middle" id="tableMapel">
    <thead class="text-center">
        <tr>
            <th>Nama Mata Pelajaran</th>
            <th width="20%">KKM</th>
            <th width="15%">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($mapel as $m)
        <tr>
            <td>{{ $m->nama_mapel }}</td>
            <td class="text-center">{{ $m->kkm }}</td>
            <td class="text-center">
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('mapel.edit', $m) }}"
                       class="btn btn-warning btn-sm px-2"
                       title="Edit">
                        <i class="bi bi-pencil-square"></i>
                    </a>

                    <form action="{{ route('mapel.destroy', $m) }}"
                          method="POST"
                          class="form-hapus">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="btn btn-danger btn-sm px-2"
                                title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

@push('scripts')
<script>
document.getElementById('searchMapel').addEventListener('keyup', function () {
    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll('#tableMapel tbody tr');

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
});
</script>
@endpush
