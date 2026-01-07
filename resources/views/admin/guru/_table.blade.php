<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th width="15%">NIP</th>
            <th>Nama</th>
            <th width="15%">No HP</th>
            <th width="15%">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($guru as $g)
        <tr>
            <td>{{ $g->nip }}</td>
            <td>{{ $g->nama }}</td>
            <td>{{ $g->no_hp }}</td>
            <td>
                <a href="{{ route('guru.edit',$g) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('guru.destroy',$g) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Hapus guru ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">Data tidak ditemukan</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $guru->links() }}
</div>
