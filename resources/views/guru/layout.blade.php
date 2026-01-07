<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Guru | Sistem Nilai SMKN 1 Lebong</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
    background-color: #f4f6f9;
    font-size: 14px;
}

/* ================= HEADER ================= */
.navbar {
    z-index: 1050;
}

/* ================= SIDEBAR ================= */
.sidebar {
    position: fixed;
    top: 56px;
    left: 0;
    width: 220px;
    height: calc(100vh - 56px);
    background: #1e293b;
    color: #fff;
    padding: 15px;
    overflow-y: auto;
}

.sidebar .title {
    font-weight: bold;
    font-size: 15px;
    margin-bottom: 15px;
}

.sidebar a {
    display: block;
    padding: 10px 12px;
    color: #cbd5e1;
    text-decoration: none;
    border-radius: 6px;
    margin-bottom: 4px;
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

/* ================= CONTENT ================= */
.content {
    margin-left: 220px;
    padding: 25px;
}

/* ================= CARD UMUM ================= */
.card {
    border-radius: 12px;
    box-shadow: 0 2px 6px rgba(0,0,0,.08);
}

/* ================= KELAS CARD ================= */
.kelas-card {
    border-radius: 14px;
    transition: .3s;
}

.kelas-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 35px rgba(0,0,0,.08) !important;
}

.kelas-strip {
    height: 6px;
    background: linear-gradient(90deg, #2563eb, #1e40af);
    border-radius: 14px 14px 0 0;
}

.tingkat-badge {
    background-color: #eef2ff;
    color: #1e40af;
    font-weight: 600;
}

/* ================= MATERI & EVALUASI ================= */
.materi-card,
.evaluasi-card {
    border-radius: 14px;
    border: 1px solid #e5e7eb;
    transition: 0.2s ease;
}

.materi-card:hover,
.evaluasi-card:hover {
    box-shadow: 0 8px 22px rgba(0,0,0,.06);
}

/* ================= BUTTON ================= */
.btn-header {
    min-width: 150px;
    height: 38px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    font-weight: 500;
}

.btn-action {
    border-width: 1.5px;
    font-weight: 500;
}

/* ================= ICON ACTION (EDIT & DELETE) ================= */
.materi-action {
    display: flex;
    gap: 6px;
}

.icon-action {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all .2s ease;
    font-size: 0.95rem;
}

.icon-action i {
    pointer-events: none;
}

/* EDIT */
.icon-edit {
    background-color: #fde68a;
    color: #78350f;
}

.icon-edit:hover {
    background-color: #fcd34d;
}

/* DELETE */
.icon-delete {
    background-color: #fecaca;
    color: #7f1d1d;
}

.icon-delete:hover {
    background-color: #fca5a5;
}


    </style>
</head>
<body>

{{-- ================= HEADER ================= --}}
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

{{-- ================= SIDEBAR ================= --}}
<div class="sidebar">
    <div class="title">Panel Guru</div>

    <a href="{{ route('guru.dashboard') }}"
       class="{{ request()->is('guru/dashboard') ? 'active' : '' }}">
        Dashboard
    </a>

    <a href="{{ route('guru.mengajar.index') }}"
       class="{{ request()->is('guru/mengajar*') ? 'active' : '' }}">
        Daftar Mengajar
    </a>

    {{-- MENU WALI KELAS --}}
    @if(auth()->user()->guru->kelasWali)
        <hr class="text-secondary">

        <a href="{{ route('wali.kelas.detail', auth()->user()->guru->kelasWali->id) }}"
           class="{{ request()->is('wali/*') ? 'active' : '' }}">
            Wali Kelas
        </a>
    @endif
</div>

{{-- ================= CONTENT ================= --}}
<div class="content">
    @yield('content')
</div>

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
                    form.submit(); // submit asli Laravel
                }
            });
        });
    });
});
</script>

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
