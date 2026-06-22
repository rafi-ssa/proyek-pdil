<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StokBensinController;
use App\Http\Controllers\LogStokController;
use App\Http\Controllers\JadwalTankiController;
use App\Http\Controllers\ReportController;

// Halaman utama langsung ke dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard tampil grafik & status
Route::get('/dashboard', [StokBensinController::class, 'dashboard'])->name('dashboard');

// CRUD Stok Bensin
Route::resource('stok', StokBensinController::class);

// Riwayat perubahan stok (log)
Route::get('/log-stok', [LogStokController::class, 'index'])->name('log.index');

// Tambah stok (BBM masuk)
Route::post('/stok/{id}/tambah', [LogStokController::class, 'tambahStok'])->name('stok.tambah');

// Kurangi stok (BBM keluar / terpakai)
Route::post('/stok/{id}/kurang', [LogStokController::class, 'kurangStok'])->name('stok.kurang');

// ====================================================
// ===============  JADWAL TANKI TRUK  ================
// ====================================================
Route::resource('jadwal-tanki', JadwalTankiController::class);

Route::get('/report', [ReportController::class, 'index'])->name('report.index');
Route::get('/report/pdf', [ReportController::class, 'pdf'])->name('report.pdf');
