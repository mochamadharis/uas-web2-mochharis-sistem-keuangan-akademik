<?php

namespace App\Exports;

use App\Models\Dosen;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GajiDosenExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Dosen::with('aktivitas')->has('aktivitas')->get()->map(function ($dosen) {
            return [
                'Nama Dosen' => $dosen->nama,
                'Total Aktivitas' => $dosen->aktivitas->count(),
                'Total Gaji' => $dosen->aktivitas->sum('honor'),
            ];
        });
    }

    public function headings(): array
    {
        return ['Nama Dosen', 'Total Aktivitas', 'Total Gaji'];
    }
}