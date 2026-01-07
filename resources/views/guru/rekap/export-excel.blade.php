<table border="1">
<tr>
    <th>Nama</th>
    @foreach($materi as $m)
        <th>{{ $m->judul }} (T)</th>
        <th>{{ $m->judul }} (UH)</th>
    @endforeach
    <th>UTS</th>
    <th>UAS</th>
    <th>Rata-rata</th>
    <th>Grade</th>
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
