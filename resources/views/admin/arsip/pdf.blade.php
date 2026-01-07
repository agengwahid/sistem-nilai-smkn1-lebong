<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-size: 12px; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:5px; }
        th { background:#eee; }
        .center { text-align:center; }
    </style>
</head>
<body>

<h3 class="center">ARSIP NILAI SISWA</h3>
<p class="center">
    Semester {{ ucfirst($semester) }}
</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>Mapel</th>
            <th>Jenis Nilai</th>
            <th>Nilai</th>
        </tr>
    </thead>
    <tbody>
        @foreach($nilai as $n)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $n->nama_siswa }}</td>
            <td>{{ $n->nama_kelas }}</td>
            <td>{{ $n->nama_mapel }}</td>
            <td>{{ strtoupper($n->jenis_nilai) }}</td>
            <td>{{ $n->nilai }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<br><br>
<table width="100%">
    <tr>
        <td width="70%"></td>
        <td class="center">
            Kepala Sekolah<br><br><br>
            (__________________)
        </td>
    </tr>
</table>

</body>
</html>
