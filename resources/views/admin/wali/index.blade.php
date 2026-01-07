@extends('admin.layout')

@section('content')
<h4 class="mb-3">Data Wali Siswa</h4>

@if(session('ok'))
<div class="alert alert-success">
    {{ session('ok') }}
</div>
@endif

{{-- HEADER ACTION --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('admin.wali-siswa.create') }}"
       class="btn btn-primary btn-sm px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Wali Siswa
    </a>

    <input type="text"
           id="searchWali"
           class="form-control form-control-sm w-25"
           placeholder="🔍 Cari Nama / Siswa / No HP">
</div>

{{-- TABLE --}}
<table class="table table-bordered align-middle" id="tableWali">
    <thead class="text-center">
        <tr>
            <th width="5%">No</th>
            <th>Nama Wali</th>
            <th>Siswa</th>
            <th width="20%">No HP</th>
            <th width="15%">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($wali as $i => $w)
        <tr>
            <td class="text-center">{{ $i + 1 }}</td>
            <td>{{ $w->nama }}</td>
            <td>{{ $w->siswa->nama }}</td>
            <td class="text-center">{{ $w->no_hp }}</td>
            <td class="text-center">
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('admin.wali-siswa.edit', $w->id) }}"
                       class="btn btn-warning btn-sm px-2"
                       title="Edit">
                        <i class="bi bi-pencil-square"></i>
                    </a>

                    {{-- Reset Password --}}
                    <form action="{{ route('admin.user.reset-password', $w->user_id) }}"
                        method="POST"
                        class="form-reset-password">
                        @csrf
                        <button type="submit"
                                class="btn btn-sm"
                                style="background:#f59e0b;color:black"
                                title="Reset Password">
                            <i class="bi bi-key-fill"></i>
                        </button>
                    </form>

                    <form action="{{ route('admin.wali-siswa.destroy', $w->id) }}"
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
document.getElementById('searchWali').addEventListener('keyup', function () {
    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll('#tableWali tbody tr');

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
});
</script>
@endpush
