<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AktivitasDosen extends Model
{
    protected $table = 'aktivitas_dosens';

    protected $fillable = [
        'dosen_id',
        'jenis_aktivitas',
        'jumlah',
        'honor_satuan',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'honor_satuan' => 'integer',
    ];

    // RELASI KE DOSEN
    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    /**
     * ======================================
     * ACCESSOR: TOTAL HONOR
     * ======================================
     * Dipakai untuk:
     * - tabel aktivitas
     * - rekap gaji
     * - dashboard
     */
    public function getTotalHonorAttribute()
    {
        return $this->jumlah * $this->honor_satuan;
    }
}