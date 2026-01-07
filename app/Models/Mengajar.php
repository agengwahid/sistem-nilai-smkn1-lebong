<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mengajar extends Model
{
    protected $table = 'mengajar';

    protected $fillable = [
        'guru_id',
        'mapel_id',
        'kelas_id',
        'tahun_ajar_id',
        'semester',
    ];

    /* ================= RELASI ================= */

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function tahunAjar()
    {
        return $this->belongsTo(TahunAjar::class);
    }

    public function materi()
    {
        return $this->hasMany(Materi::class);
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }
}
