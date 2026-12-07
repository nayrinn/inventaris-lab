<?php

use App\Http\Controllers\Admin\BarangController as AdminBarangController;
use App\Http\Controllers\Admin\KondisiController;
use App\Http\Controllers\Admin\LokasiController;
use App\Http\Controllers\Admin\MutasiController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPeminjamanController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Laboran\BarangController as LaboranBarangController;
use App\Http\Controllers\Laboran\PeminjamanController as LaboranPeminjamanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.barang.index');
    })->name('dashboard');

    Route::resource('lokasi', LokasiController::class);
    Route::resource('kondisi', KondisiController::class);
    Route::resource('barang', AdminBarangController::class);
    Route::resource('peminjaman', AdminPeminjamanController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::post('peminjaman/{peminjaman}/approve', [AdminPeminjamanController::class, 'approve'])->name('peminjaman.approve');
    Route::post('peminjaman/{peminjaman}/kembali', [AdminPeminjamanController::class, 'kembali'])->name('peminjaman.kembali');
    Route::post('peminjaman/{peminjaman}/batal', [AdminPeminjamanController::class, 'batal'])->name('peminjaman.batal');

    Route::resource('mutasi', MutasiController::class)->only(['index', 'create', 'store', 'show']);

    Route::get('report', [ReportController::class, 'index'])->name('report.index');
    Route::get('report/inventaris/pdf', [ReportController::class, 'inventarisPdf'])->name('report.inventaris.pdf');
    Route::get('report/inventaris/excel', [ReportController::class, 'inventarisExcel'])->name('report.inventaris.excel');
    Route::get('report/peminjaman/pdf', [ReportController::class, 'peminjamanPdf'])->name('report.peminjaman.pdf');
    Route::get('report/peminjaman/excel', [ReportController::class, 'peminjamanExcel'])->name('report.peminjaman.excel');
    Route::get('report/mutasi/pdf', [ReportController::class, 'mutasiPdf'])->name('report.mutasi.pdf');
    Route::get('report/mutasi/excel', [ReportController::class, 'mutasiExcel'])->name('report.mutasi.excel');
});

// Laboran routes
Route::middleware(['auth', 'role:laboran'])->prefix('laboran')->name('laboran.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('laboran.barang.index');
    })->name('dashboard');

    Route::resource('barang', LaboranBarangController::class)->only(['index', 'show']);
    Route::resource('peminjaman', LaboranPeminjamanController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('peminjaman/{peminjaman}/batal', [LaboranPeminjamanController::class, 'batal'])->name('peminjaman.batal');
});

require __DIR__.'/auth.php';