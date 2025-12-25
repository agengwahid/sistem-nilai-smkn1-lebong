<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';

    protected $fillable = [
        'user_id',
        'nip',
        'nama',
        'no_hp'
    ];

    /* ================= RELASI ================= */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // guru mengajar banyak mapel & kelas
    public function mengajar()
    {
        return $this->hasMany(Mengajar::class);
    }

    // guru bisa menjadi wali kelas
    public function kelasWali()
    {
        return $this->hasOne(Kelas::class, 'wali_kelas_id');
    }
}
