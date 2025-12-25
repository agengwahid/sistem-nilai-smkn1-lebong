<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Guru</title>

    <!-- BOOTSTRAP WAJIB -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        .sidebar {
            width: 220px;
            min-height: 100vh;
            background: #1e293b;
            color: #fff;
            position: fixed;
        }

        .sidebar a {
            display: block;
            padding: 10px 15px;
            color: #cbd5e1;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #334155;
            color: #fff;
        }

        .content {
            margin-left: 220px;
            padding: 25px;
        }

        /* CARD MATERI */
        .materi-card {
            position: relative;
        }

        .materi-action {
            position: absolute;
            top: 8px;
            right: 8px;
            display: flex;
            gap: 6px;
        }

        .icon-btn {
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h6 class="p-3 fw-bold">Dashboard Guru</h6>
    <a href="{{ route('guru.dashboard') }}">Dashboard</a>
    <a href="{{ route('guru.mengajar.index') }}">Daftar Mengajar</a>
</div>

<div class="content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
