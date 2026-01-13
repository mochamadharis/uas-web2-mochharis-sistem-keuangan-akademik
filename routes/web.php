<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AktivitasDosenController;
use App\Http\Controllers\LaporanGajiController;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Prodi;
use App\Models\AktivitasDosen;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard (Statistik)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $totalGaji = AktivitasDosen::sum(
        DB::raw('jumlah * honor_satuan')
    );

    return view('dashboard', [
        'totalMahasiswa' => Mahasiswa::count(),
        'totalDosen'     => Dosen::count(),
        'totalProdi'     => Prodi::count(),
        'totalGaji'      => $totalGaji,
    ]);
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

Route::get('/ajax/mahasiswa', [MahasiswaController::class, 'ajax'])
    ->name('ajax.mahasiswa');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Master Data
    Route::resource('prodi', ProdiController::class);
    Route::resource('dosen', DosenController::class);
    Route::resource('mahasiswa', MahasiswaController::class);

    // ✅ AKTIVITAS DOSEN (HANYA SATU, DI DALAM AUTH)
    Route::resource('aktivitas', AktivitasDosenController::class)
        ->parameters([
            'aktivitas' => 'aktivitas'
        ]);

    // Laporan Gaji
    Route::get('/laporan-gaji', [LaporanGajiController::class, 'index']);
    Route::get('/laporan-gaji/pdf', [LaporanGajiController::class, 'pdf']);
    Route::get('/laporan-gaji/excel', [LaporanGajiController::class, 'excel']);

    Route::get('/penggajian', [LaporanGajiController::class, 'penggajian'])
        ->name('penggajian.index');
});

// AJAX DATATABLES DOSEN
    Route::get('/ajax/dosen', [DosenController::class, 'ajax'])
        ->name('dosen.ajax');



require __DIR__.'/auth.php';