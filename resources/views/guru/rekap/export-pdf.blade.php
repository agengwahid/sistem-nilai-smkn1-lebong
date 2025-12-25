<!DOCTYPE html>
<html>
<head>
    <style>
        table { width:100%; border-collapse:collapse; font-size:10px; }
        th, td { border:1px solid #000; padding:4px; text-align:center; }
    </style>
</head>
<body>

<h3>Rekap Nilai</h3>
<p>
    Mapel: {{ $mengajar->mapel->nama_mapel }} <br>
    Kelas: {{ $mengajar->kelas->nama_kelas }}
</p>

<table>
<tr>
    <th>Nama</th>
    @foreach($materi as $m)
        <th colspan="2">{{ $m->judul }}</th>
    @endforeach
    <th>UTS</th>
    <th>UAS</th>
    <th>Rata-rata</th>
    <th>Grade</th>
</tr>

<tr>
    <th></th>
    @foreach($materi as $m)
        <th>T</th><th>UH</th>
    @endforeach
    <th></th><th></th><th></th><th></th>
</tr>

@foreach($siswa as $s)
<tr>
    <td>{{ $s->nama }}</td>

    @foreach($materi as $m)
        <td>{{ $nilai[$s->id]->where('materi_id',$m->id)->where('jenis_nilai','tugas')->first()->nilai ?? 0 }}</td>
        <td>{{ $nilai[$s->id]->where('materi_id',$m->id)->where('jenis_nilai','uh')->first()->nilai ?? 0 }}</td>
    @endforeach

    <td>{{ $nilai[$s->id]->where('jenis_nilai','uts')->first()->nilai ?? 0 }}</td>
    <td>{{ $nilai[$s->id]->where('jenis_nilai','uas')->first()->nilai ?? 0 }}</td>
    <td>{{ $rekap[$s->id]['rata'] }}</td>
    <td>{{ $rekap[$s->id]['grade'] }}</td>
</tr>
@endforeach
</table>

</body>
</html>
