@extends('admin.layout')

@section('content')
<h4 class="mb-3">Data Siswa</h4>

@if(session('ok'))
<div class="alert alert-success">
    {{ session('ok') }}
</div>
@endif

{{-- HEADER ACTION --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('siswa.create') }}"
       class="btn btn-primary btn-sm px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Siswa
    </a>

    <input type="text"
           id="searchSiswa"
           class="form-control form-control-sm w-25"
           placeholder="🔍 Cari NIS / Nama">
</div>

{{-- TABLE --}}
<table class="table table-bordered align-middle" id="tableSiswa">
    <thead class="text-center">
        <tr>
            <th width="20%">NIS</th>
            <th>Nama</th>
            <th width="25%">Kelas</th>
            <th width="15%">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($siswa as $s)
        <tr>
            <td class="text-center">{{ $s->nis }}</td>
            <td>{{ $s->nama }}</td>
            <td class="text-center">
                {{ optional($s->kelas)->nama_kelas ?? '-' }}
            </td>
            <td class="text-center">
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('siswa.edit', $s->id) }}"
                       class="btn btn-warning btn-sm px-2"
                       title="Edit">
                        <i class="bi bi-pencil-square"></i>
                    </a>

                    {{-- Reset Password --}}
                    <form action="{{ route('admin.user.reset-password', $s->user_id) }}"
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

                    <form action="{{ route('siswa.destroy', $s->id) }}"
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
document.getElementById('searchSiswa').addEventListener('keyup', function () {
    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll('#tableSiswa tbody tr');

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
});
</script>
@endpush
