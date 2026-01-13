<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Exports\GajiDosenExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanGajiController extends Controller
{
    public function index()
    {
        $dosens = Dosen::with('aktivitas')->has('aktivitas')->get();
        return view('laporan.gaji', compact('dosens'));
    }

    public function pdf()
{
    $dosens = Dosen::with('aktivitas')->has('aktivitas')->get();
    $pdf = Pdf::loadView('laporan.gaji_pdf', compact('dosens'));
    return $pdf->download('laporan-gaji-dosen.pdf');
}

public function excel()
{
    return Excel::download(new GajiDosenExport, 'laporan-gaji-dosen.xlsx');
}

public function penggajian()
{
    $dosens = Dosen::with('aktivitas')->has('aktivitas')->get();

    return view('penggajian.index', compact('dosens'));
}

}
