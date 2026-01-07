@extends('admin.layout')

@section('content')
<h4 class="mb-3">Data Guru</h4>

@if(session('ok'))
<div class="alert alert-success">
    {{ session('ok') }}
</div>
@endif

{{-- HEADER ACTION --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('guru.create') }}" class="btn btn-primary btn-sm px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Guru
    </a>

    <input type="text"
           id="searchGuru"
           class="form-control form-control-sm w-25"
           placeholder="🔍 Cari NIP / Nama / No HP">
</div>

{{-- TABLE --}}
<table class="table table-bordered align-middle" id="tableGuru">
    <thead class="text-center">
        <tr>
            <th width="20%">NIP</th>
            <th>Nama</th>
            <th width="20%">No HP</th>
            <th width="15%">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($guru as $g)
        <tr>
            <td class="text-center">{{ $g->nip }}</td>
            <td>{{ $g->nama }}</td>
            <td class="text-center">{{ $g->no_hp }}</td>
            <td class="text-center">
                <div class="d-flex justify-content-center gap-2">
                    {{-- Edit --}}
                    <a href="{{ route('guru.edit', $g) }}"
                    class="btn btn-warning btn-sm"
                    title="Edit">
                        <i class="bi bi-pencil-square text-dark"></i>
                    </a>

                    {{-- Reset Password --}}
                    <form action="{{ route('admin.user.reset-password', $g->user_id) }}"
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

                    {{-- Hapus --}}
                    <form action="{{ route('guru.destroy', $g) }}"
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
document.getElementById('searchGuru').addEventListener('keyup', function () {
    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll('#tableGuru tbody tr');

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
});
</script>
@endpush
