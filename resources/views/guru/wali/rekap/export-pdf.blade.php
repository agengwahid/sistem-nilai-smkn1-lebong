<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Nilai Kelas</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background: #eee; }
        h3, h4 { text-align: center; margin: 0; }
    </style>
</head>
<body>

<h3>REKAP NILAI AKHIR KELAS</h3>
<h4>SMKN 1 Lebong</h4>

<p>
    <strong>Kelas:</strong> {{ $kelas->nama_kelas }} <br>
    <strong>Tahun Ajar:</strong> {{ $tahunAjar->tahun }} <br>
    <strong>Semester:</strong> {{ ucfirst($semester) }}
</p>

<table>
    <thead>
    <tr>
        <th>No</th>
        <th>Nama Siswa</th>
        @foreach ($kelas->mengajar as $m)
            <th>{{ $m->mapel->nama_mapel }}</th>
        @endforeach
        <th>Rata-rata</th>
        <th>Predikat</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($siswa as $i => $s)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $s->nama }}</td>

        @foreach ($kelas->mengajar as $m)
            <td>
                {{ $rekap[$s->id]['mapel'][$m->mapel->nama_mapel] ?? 0 }}
            </td>
        @endforeach

        <td>{{ $rekap[$s->id]['rata'] }}</td>
        <td>{{ $rekap[$s->id]['predikat'] }}</td>
    </tr>
    @endforeach
    </tbody>
</table>

<br><br>
<p style="text-align:right">
    Wali Kelas,<br><br><br>
    <strong>{{ auth()->user()->guru->nama }}</strong>
</p>

</body>
</html>
