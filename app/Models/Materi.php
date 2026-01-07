<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $table = 'materi';

    protected $fillable = [
    'mengajar_id',
    'judul',
    'deskripsi',
    'semester',
    ];


    public function mengajar()
    {
        return $this->belongsTo(Mengajar::class);
    }
}
