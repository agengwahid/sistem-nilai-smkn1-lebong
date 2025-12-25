<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAjar extends Model
{
    protected $table = 'tahun_ajar';

    protected $fillable = [
        'tahun',
        'aktif'
    ];

    public function mengajar()
    {
        return $this->hasMany(Mengajar::class);
    }
}
