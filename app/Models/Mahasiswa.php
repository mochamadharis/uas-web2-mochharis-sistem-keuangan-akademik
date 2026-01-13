<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = ['nim', 'nama', 'prodi_id'];

public function prodi() {
    return $this->belongsTo(Prodi::class);
}

}
