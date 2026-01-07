<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin | Sistem Nilai SMKN 1 Lebong</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f4f6f9;
            font-size: 14px;
            margin: 0;
        }

        /* NAVBAR */
        .navbar {
            z-index: 1050;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 56px;
            left: 0;
            width: 16.6667%;
            height: calc(100vh - 56px);
            background: #1e293b;
            color: #fff;
            overflow-y: auto;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 10px;
            display: block;
            border-radius: 6px;
            margin-bottom: 4px;
        }

        .sidebar a.active {
            background: #2563eb;
            color: #fff !important;
            font-weight: 600;
        }

        .sidebar a:hover {
            background: #334155;
            color: #fff;
        }

        .sidebar .title {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 20px;
        }

        /* CONTENT */
        .content {
            margin-left: 16.6667%;
            padding: 25px;
            min-height: calc(100vh - 56px - 50px);
        }

        /* CARD */
        .card {
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,.06);
        }

        .card-stat {
            border-left: 4px solid #dee2e6;
        }

        .table {
            border-collapse: collapse;
        }

        .table th,
        .table td {
            border: 1px solid #6b7280; /* abu tua, jelas */
        }

        .table th {
            background-color: #e2e8f0;
            font-weight: 600;
            color: #1e293b;
        }

        
        .table tbody tr:hover {
            background-color: inherit !important;
        }

        
        .btn {
            transition: none;
        }

        .btn-sm {
            min-height: 30px;
        }

        .btn i {
            vertical-align: middle;
        }
        
        .footer {
            margin-left: 16.6667%;
            width: calc(100% - 16.6667%);
            background-color: #f8f9fa;
            border-top: 1px solid #dee2e6;
            padding: 12px 0;
            text-align: center;
            font-size: 13px;
            color: #6c757d;
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-dark bg-dark px-4 sticky-top shadow-sm">
    <div class="d-flex align-items-center gap-2">
        <img src="{{ asset('images/logosmkn1lebong.png') }}" alt="Logo SMKN 1 Lebong" height="28">
        <span class="navbar-brand fw-semibold mb-0">
            Sistem Nilai SMKN 1 Lebong
        </span>
    </div>

    <div class="dropdown">
        <button class="btn btn-dark dropdown-toggle d-flex align-items-center gap-2"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false">

            {{-- ICON USER --}}
            <i class="bi bi-person-circle fs-5"></i>

            {{-- NAMA USER --}}
            <span class="d-none d-md-inline">
                {{ auth()->user()->nama ?? auth()->user()->username }}
            </span>
        </button>

        <ul class="dropdown-menu dropdown-menu-end shadow">
            <li>
                <a class="dropdown-item" href="{{ route('profil') }}">
                    Profil
                </a>
            </li>

            <li>
                <a class="dropdown-item" href="{{ route('password.edit') }}">
                    Ganti Password
                </a>
            </li>

            <li><hr class="dropdown-divider"></li>

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        Logout
                     </button>
                </form>
            </li>
        </ul>
    </div>
</nav>

{{-- MAIN LAYOUT --}}
<div class="container-fluid">
    <div class="row">
        {{-- SIDEBAR --}}
        <div class="col-md-2 sidebar p-3">
            <div class="title">Admin Panel</div>

            <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            @php
                $masterActive = request()->is(
                    'admin/guru*',
                    'admin/siswa*',
                    'admin/kelas*',
                    'admin/mapel*',
                    'admin/wali-siswa*'
                );
            @endphp

            <a data-bs-toggle="collapse"
               href="#masterData"
               class="d-flex justify-content-between align-items-center {{ $masterActive ? 'active' : '' }}">
                Kelola Master Data
                <span>▾</span>
            </a>

            <div class="collapse {{ $masterActive ? 'show' : '' }} ps-2" id="masterData">
                <a href="/admin/guru" class="{{ request()->is('admin/guru*') ? 'active' : '' }}">Data Guru</a>
                <a href="/admin/siswa" class="{{ request()->is('admin/siswa*') ? 'active' : '' }}">Data Siswa</a>
                <a href="/admin/kelas" class="{{ request()->is('admin/kelas*') ? 'active' : '' }}">Data Kelas</a>
                <a href="/admin/mapel" class="{{ request()->is('admin/mapel*') ? 'active' : '' }}">Data Mapel</a>
                <a href="/admin/wali-siswa" class="{{ request()->is('admin/wali-siswa*') ? 'active' : '' }}">Data Wali Siswa</a>
            </div>

            <a href="/admin/tahun-ajar" class="{{ request()->is('admin/tahun-ajar*') ? 'active' : '' }}">Tahun Ajar</a>
            <a href="/admin/naik-kelas" class="{{ request()->is('admin/naik-kelas*') ? 'active' : '' }}">Naik Kelas</a>
            <a href="/admin/mengajar" class="{{ request()->is('admin/mengajar*') ? 'active' : '' }}">Kelola Mengajar</a>
            <a href="/admin/arsip-nilai" class="{{ request()->is('admin/arsip-nilai*') ? 'active' : '' }}">Arsip Nilai</a>
            <a href="/admin/maintenance" class="{{ request()->is('admin/maintenance*') ? 'active' : '' }}">Maintenance Sistem</a>
        </div>

        {{-- CONTENT --}}
        <div class="col-md-10 content">
            @yield('content')
        </div>
    </div>
</div>

{{-- FOOTER (FULL WIDTH, DI LUAR GRID) --}}
<footer class="footer">
    © {{ date('Y') }} Sistem Informasi Nilai Siswa – SMKN 1 Lebong
</footer>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.form-hapus').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Data yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll('.form-reset-password').forEach(form => {
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        Swal.fire({
            title: 'Reset Password?',
            text: 'Password akan direset ke default dan tidak bisa dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f59e0b',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Reset',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
@endpush

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session('success') }}',
        timer: 2000,
        showConfirmButton: false
    });
</script>
@endif

{{-- ALERT ERROR DARI SESSION --}}
@if(session()->has('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: "{{ session('error') }}"
    });
</script>
@endif

{{-- ALERT ERROR DARI VALIDATION / withErrors --}}
@if($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: "{{ $errors->first() }}"
    });
</script>
@endif

@stack('scripts')
</body>
</html>
