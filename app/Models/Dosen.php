<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $fillable = [
        'nama',
        'prodi_id',
        'foto'
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($dosen) {
            $dosen->aktivitas()->delete();

            if ($dosen->foto) {
                \Storage::disk('public')->delete('dosen/' . $dosen->foto);
            }
        });
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class);
    }

    public function aktivitas()
    {
        return $this->hasMany(AktivitasDosen::class);
    }

    // 🔑 FOTO URL (DEFAULT JIKA KOSONG)
    public function getFotoUrlAttribute()
    {
        if ($this->foto) {
            return asset('storage/dosen/' . $this->foto);
        }

        return asset('storage/images/default-avatar.png');
    }
}