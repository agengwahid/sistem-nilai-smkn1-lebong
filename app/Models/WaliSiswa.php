<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaliSiswa extends Model
{
    protected $table = 'wali_siswa';

    protected $fillable = [
        'user_id',
        'nama',
        'siswa_id'
    ];

    /* ================= RELASI ================= */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
