@extends('admin.layout')

@section('content')
<h4 class="mb-1">Maintenance Sistem</h4>
<p class="text-muted mb-4">
    Menu ini digunakan untuk melakukan pemeliharaan sistem,
    khususnya pengamanan dan pencadangan data.
</p>

<div class="row g-4">
    {{-- BACKUP DATABASE --}}
    <div class="col-md-6">
        <div class="card border-warning h-100">
            <div class="card-body d-flex flex-column">
                <div class="mb-3">
                    <span class="badge bg-warning text-dark mb-2">
                        Penting
                    </span>
                    <h5 class="fw-bold text-warning mb-2">
                        Backup Database
                    </h5>

                    <p class="text-muted mb-3">
                        Fitur ini digunakan untuk mencadangkan seluruh data
                        sistem dalam bentuk file <strong>SQL</strong>.
                        File backup dapat digunakan untuk pemulihan data
                        apabila terjadi kerusakan atau kehilangan data.
                    </p>

                    <ul class="small text-muted">
                        <li>Backup dilakukan secara manual</li>
                        <li>Disarankan dilakukan secara berkala</li>
                        <li>File akan terunduh otomatis</li>
                    </ul>
                </div>

                <form method="POST"
                      action="{{ route('admin.backup.database') }}"
                      onsubmit="return confirm('Yakin ingin melakukan backup database sekarang?')"
                      class="mt-auto">
                    @csrf
                    <button class="btn btn-warning w-100">
                        Backup Database Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- INFORMASI --}}
    <div class="col-md-6">
        <div class="alert alert-info h-100">
            <h6 class="fw-bold mb-2">Catatan Penting</h6>
            <p class="mb-2">
                Backup database dilakukan oleh administrator
                sebagai bagian dari pemeliharaan sistem.
            </p>
            <ul class="mb-0 small">
                <li>Pastikan backup disimpan di tempat yang aman</li>
                <li>Backup tidak dilakukan secara otomatis</li>
                <li>Hanya admin yang memiliki akses menu ini</li>
            </ul>
        </div>
    </div>
</div>
@endsection
