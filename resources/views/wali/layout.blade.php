<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Wali Siswa | Sistem Nilai SMKN 1 Lebong</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background-color: #f4f6f9;
            font-size: 14px;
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
            width: 220px;
            height: calc(100vh - 56px);
            background: #1e293b;
            padding: 15px;
            overflow-y: auto;
        }

        .sidebar .title {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 20px;
            color: #fff;
        }

        .sidebar a {
            display: block;
            padding: 10px 14px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 6px;
        }

        .sidebar a:hover {
            background: #334155;
            color: #fff;
        }

        .sidebar a.active {
            background: #2563eb;
            color: #fff;
            font-weight: 600;
        }

        /* CONTENT */
        .content {
            margin-left: 220px;
            padding: 25px;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,.08);
        }

        .hover-shadow {
            transition: .25s ease;
        }

        .hover-shadow:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 35px rgba(0,0,0,.08) !important;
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

{{-- SIDEBAR --}}
<div class="sidebar">
    <div class="title">Dashboard Wali Siswa</div>

    <a href="{{ route('wali.dashboard') }}"
       class="{{ request()->is('wali/dashboard') ? 'active' : '' }}">
        Dashboard
    </a>

    <a href="{{ route('wali.nilai.index') }}"
       class="{{ request()->is('wali/nilai') ? 'active' : '' }}">
        Nilai Semester Aktif
    </a>

    <a href="{{ route('wali.nilai.riwayat') }}"
       class="{{ request()->is('wali/nilai/riwayat*') ? 'active' : '' }}">
        Riwayat Nilai
    </a>
</div>

{{-- CONTENT --}}
<div class="content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
{{-- Script khusus halaman (grafik, dll) --}}
@stack('scripts')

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
</body>
</html>
