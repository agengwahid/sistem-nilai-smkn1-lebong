<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'user_id',
        'nis',
        'nama',
        'kelas_id',
        'status'
    ];

    /* ================= RELASI ================= */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }

    public function wali()
    {
        return $this->hasOne(WaliSiswa::class);
    }

    public function kelasAktif()
    {
        return $this->kelas()
            ->wherePivot('tahun_ajar_id', tahunAjarAktif()->id);
    }

    // riwayat kelas
    public function riwayatKelas()
    {
        return $this->belongsToMany(
            Kelas::class,
            'siswa_kelas'
        )->withPivot('tahun_ajar_id')
         ->withTimestamps();
    }

}
