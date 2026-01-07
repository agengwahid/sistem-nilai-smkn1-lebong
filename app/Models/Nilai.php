<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';

    protected $fillable = [
        'siswa_id',
        'mengajar_id',
        'tahun_ajar_id',
        'materi_id',
        'jenis_nilai',
        'semester',
        'nilai',
        'status',
    ];

    /* ================= RELASI ================= */

    public function tahunAjar()
    {
        return $this->belongsTo(TahunAjar::class, 'tahun_ajar_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }

    public function mengajar()
    {
        return $this->belongsTo(Mengajar::class);
    }
}
