@extends('admin.layout')

@section('content')
<h4 class="mb-3">Penugasan Guru Mengajar</h4>

@if(session('ok'))
<div class="alert alert-success">
    {{ session('ok') }}
</div>
@endif

{{-- HEADER ACTION + FILTER --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('mengajar.create') }}"
       class="btn btn-primary btn-sm px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Penugasan
    </a>

    <div class="d-flex gap-2">
        {{-- FILTER SEMESTER --}}
        <select id="filterSemester"
                class="form-select form-select-sm"
                style="width:150px">
            <option value="">Semua Semester</option>
            <option value="ganjil">Semester Ganjil</option>
            <option value="genap">Semester Genap</option>
        </select>

        {{-- SEARCH --}}
        <input type="text"
               id="searchMengajar"
               class="form-control form-control-sm"
               style="width:260px"
               placeholder="Cari Guru / Kelas / Mapel / Tahun">
    </div>
</div>

<table class="table table-bordered align-middle" id="tableMengajar">
<thead class="text-center">
<tr>
    <th>Guru</th>
    <th>Kelas</th>
    <th>Mapel</th>
    <th>Tahun Ajar</th>
    <th>Semester</th>
    <th width="18%">Aksi</th>
</tr>
</thead>
<tbody>
@foreach($mengajar as $m)
<tr data-semester="{{ strtolower($m->semester) }}">
    <td>{{ $m->guru->nama }}</td>
    <td class="text-center">{{ $m->kelas->nama_kelas }}</td>
    <td>{{ $m->mapel->nama_mapel }}</td>
    <td class="text-center">{{ $m->tahunAjar->tahun }}</td>
    <td class="text-center">{{ ucfirst($m->semester) }}</td>
    <td class="text-center">
        <div class="d-flex justify-content-center gap-2">

            {{-- LOGIKA SEMESTER AKTIF --}}
            @php
                $semesterAktif =
                    $m->tahunAjar->aktif == 1 &&
                    strtolower($m->semester) ==
                    strtolower($m->tahunAjar->semester_aktif);
            @endphp

            {{-- BUKA KUNCI NILAI --}}
            <form method="POST"
                  action="{{ route('admin.nilai.buka', $m->id) }}">
                @csrf
                <button type="submit"
                        class="btn btn-warning btn-sm px-2"
                        {{ $semesterAktif ? '' : 'disabled' }}
                        title="{{ $semesterAktif
                            ? 'Buka kunci nilai'
                            : 'Semester tidak aktif' }}">
                    <i class="bi bi-unlock"></i>
                </button>
            </form>

            {{-- HAPUS --}}
            <form action="{{ route('mengajar.destroy', $m) }}"
                  method="POST"
                  class="form-hapus">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="btn btn-danger btn-sm px-2"
                        title="Hapus Penugasan">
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
const searchInput = document.getElementById('searchMengajar');
const semesterFilter = document.getElementById('filterSemester');

function filterTable() {
    let keyword = searchInput.value.toLowerCase();
    let semester = semesterFilter.value;
    let rows = document.querySelectorAll('#tableMengajar tbody tr');

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        let rowSemester = row.dataset.semester;

        let cocokSearch = text.includes(keyword);
        let cocokSemester = semester === '' || semester === rowSemester;

        row.style.display = (cocokSearch && cocokSemester) ? '' : 'none';
    });
}

searchInput.addEventListener('keyup', filterTable);
semesterFilter.addEventListener('change', filterTable);
</script>
@endpush
