@extends('admin.layout')

@section('content')
<h4 class="mb-2">Arsip Resmi Nilai Akademik</h4>

<p class="text-muted mb-3">
    Arsip nilai bersifat <strong>final</strong> dan digunakan sebagai dokumen resmi akademik.
</p>

{{-- FILTER BAR --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex gap-2">
        {{-- FILTER TAHUN AJAR --}}
        <select id="filterTahun" class="form-select form-select-sm" style="width:160px">
            <option value="">Semua Tahun Ajar</option>
            @foreach($arsip->unique('tahun_ajar_id') as $a)
                <option value="{{ $a->tahun_ajar_id }}">
                    {{ $a->tahun }}
                </option>
            @endforeach
        </select>

        {{-- FILTER SEMESTER --}}
        <select id="filterSemester" class="form-select form-select-sm" style="width:140px">
            <option value="">Semua Semester</option>
            <option value="ganjil">Ganjil</option>
            <option value="genap">Genap</option>
        </select>
    </div>

    {{-- SEARCH --}}
    <input type="text"
           id="searchArsip"
           class="form-control form-control-sm"
           style="width:260px"
           placeholder="🔍 Cari Kelas / Mapel">
</div>

{{-- TABLE --}}
<table class="table table-bordered align-middle" id="tableArsip">
    <thead class="text-center">
        <tr>
            <th>Kelas</th>
            <th>Mapel</th>
            <th>Tahun Ajar</th>
            <th>Semester</th>
            <th width="15%">Jumlah Siswa</th>
            <th width="15%">Rata-rata</th>
            <th width="18%">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($arsip as $row)
        <tr
            data-tahun="{{ $row->tahun_ajar_id }}"
            data-semester="{{ strtolower($row->semester) }}"
        >
            <td class="text-center">{{ $row->nama_kelas }}</td>
            <td>{{ $row->nama_mapel }}</td>

            {{-- TAHUN AJAR BADGE --}}
            <td class="text-center">
                <span class="badge bg-secondary">
                    {{ $row->tahun }}
                </span>
            </td>

            {{-- SEMESTER BADGE --}}
            <td class="text-center">
                @if($row->semester == 'ganjil')
                    <span class="badge bg-primary">Ganjil</span>
                @else
                    <span class="badge bg-success">Genap</span>
                @endif
            </td>

            <td class="text-center">{{ $row->jumlah_siswa }}</td>

            <td class="text-center">
                {{ number_format($row->rata_rata, 2) }}
            </td>

            <td class="text-center">
                <a href="{{ route('admin.arsip-nilai.detail', [
                    'kelas_id' => $row->kelas_id,
                    'tahun_ajar_id' => $row->tahun_ajar_id,
                    'semester' => $row->semester
                ]) }}"
                   class="btn btn-primary btn-sm px-3"
                   title="Lihat Detail Arsip">
                    <i class="bi bi-eye me-1"></i> Detail
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

@push('scripts')
<script>
const searchInput = document.getElementById('searchArsip');
const filterTahun = document.getElementById('filterTahun');
const filterSemester = document.getElementById('filterSemester');

function filterArsip() {
    let keyword = searchInput.value.toLowerCase();
    let tahun = filterTahun.value;
    let semester = filterSemester.value;

    let rows = document.querySelectorAll('#tableArsip tbody tr');

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        let rowTahun = row.dataset.tahun;
        let rowSemester = row.dataset.semester;

        let cocokSearch = text.includes(keyword);
        let cocokTahun = tahun === '' || tahun === rowTahun;
        let cocokSemester = semester === '' || semester === rowSemester;

        row.style.display = (cocokSearch && cocokTahun && cocokSemester)
            ? ''
            : 'none';
    });
}

searchInput.addEventListener('keyup', filterArsip);
filterTahun.addEventListener('change', filterArsip);
filterSemester.addEventListener('change', filterArsip);
</script>
@endpush
