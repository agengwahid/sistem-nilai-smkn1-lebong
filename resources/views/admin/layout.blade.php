<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin | Sistem Nilai SMKN 1 Lebong</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f4f6f9;
            font-size: 14px;
        }
        .sidebar {
            background: #1e293b;
            min-height: 100vh;
            color: #fff;
        }
        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 10px;
            display: block;
            border-radius: 6px;
            margin-bottom: 4px;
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
        .content {
            padding: 25px;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,.08);
        }
        .table th {
            background-color: #e2e8f0;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand fw-bold">Sistem Nilai SMKN 1 Lebong</span>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-sm btn-danger">Logout</button>
    </form>
</nav>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar p-3">
            <div class="title">Admin Panel</div>
            <a href="/admin/dashboard">Dashboard</a>
            <a href="/admin/guru">Data Guru</a>
            <a href="/admin/siswa">Data Siswa</a>
            <a href="/admin/kelas">Data Kelas</a>
            <a href="/admin/mapel">Data Mapel</a>
            <a href="/admin/mengajar">Kelola Mengajar</a>
        </div>
        <div class="col-md-10 content">
            @yield('content')
        </div>
    </div>
</div>

</body>
</html>
