<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
});

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard (Owner & Staf)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Transaksi (Owner & Staf)
    Route::resource('transaksi', TransaksiController::class);

    // Pelanggan (Owner & Staf)
    Route::resource('pelanggan', PelangganController::class);

    // Paket (Owner Only)
    Route::middleware('role:owner')->group(function () {
        Route::resource('paket', PaketController::class);

        // Reporting
        Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
        Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
    });
});
