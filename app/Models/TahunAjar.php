<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/TahunAjar.php
class TahunAjar extends Model
{
    protected $table = 'tahun_ajar';
    
    protected $fillable = ['tahun','semester_aktif','aktif'];

    public function mengajar()
    {
        return $this->hasMany(Mengajar::class);
    }
}
