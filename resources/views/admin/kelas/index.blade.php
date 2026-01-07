@extends('admin.layout')

@section('content')
<h4 class="mb-3">Data Kelas</h4>

@if(session('ok'))
<div class="alert alert-success">
    {{ session('ok') }}
</div>
@endif

{{-- HEADER ACTION --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('kelas.create') }}"
       class="btn btn-primary btn-sm px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kelas
    </a>

    <input type="text"
           id="searchKelas"
           class="form-control form-control-sm w-25"
           placeholder="🔍 Cari Nama Kelas / Wali">
</div>

{{-- TABLE --}}
<table class="table table-bordered align-middle" id="tableKelas">
    <thead class="text-center">
        <tr>
            <th>Nama Kelas</th>
            <th>Wali Kelas</th>
            <th width="15%">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kelas as $k)
        <tr>
            <td>{{ $k->nama_kelas }}</td>
            <td class="text-center">{{ $k->waliKelas->nama ?? '-' }}</td>
            <td class="text-center">
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('kelas.edit', $k->id) }}"
                       class="btn btn-warning btn-sm px-2"
                       title="Edit">
                        <i class="bi bi-pencil-square"></i>
                    </a>

                    <form action="{{ route('kelas.destroy', $k->id) }}"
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
document.getElementById('searchKelas').addEventListener('keyup', function () {
    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll('#tableKelas tbody tr');

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
});
</script>
@endpush
