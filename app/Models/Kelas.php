<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'wali_kelas_id',
        'tingkat',
    ];

    /* ================= RELASI ================= */

    public function waliKelas()
    {
        return $this->belongsTo(Guru::class, 'wali_kelas_id');
    }

    public function mengajar()
    {
        return $this->hasMany(Mengajar::class);
    }
    
    public function siswaAktif()
{
    return $this->belongsToMany(Siswa::class, 'siswa_kelas')
        ->withPivot('tahun_ajar_id')
        ->wherePivot('tahun_ajar_id', tahunAjarAktif()->id);
}

    public function riwayatSiswa()
    {
        return $this->belongsToMany(
            Siswa::class,
            'siswa_kelas'
        )->withPivot('tahun_ajar_id')
         ->withTimestamps();
    }

}
