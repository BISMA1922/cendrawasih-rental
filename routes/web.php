<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\Portal\PelangganAuthController;
use App\Http\Controllers\Portal\PortalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Situs publik & portal pelanggan
|--------------------------------------------------------------------------
*/
Route::get('/', [PortalController::class, 'beranda'])->name('beranda');

Route::middleware('guest:pelanggan')->group(function () {
    Route::get('/masuk', [PelangganAuthController::class, 'showLogin'])->name('portal.login');
    Route::post('/masuk', [PelangganAuthController::class, 'login'])->name('portal.login.attempt');
    Route::get('/daftar', [PelangganAuthController::class, 'showRegister'])->name('portal.register');
    Route::post('/daftar', [PelangganAuthController::class, 'register'])->name('portal.register.store');
});

Route::middleware('auth:pelanggan')->prefix('akun')->name('portal.')->group(function () {
    Route::post('/keluar', [PelangganAuthController::class, 'logout'])->name('logout');
    Route::get('/', [PortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/pesan', [PortalController::class, 'create'])->name('pesan');
    Route::post('/pesan', [PortalController::class, 'store'])->name('pesan.store');
    Route::get('/pesanan/{pemesanan}', [PortalController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{pemesanan}/batal', [PortalController::class, 'batal'])->name('pesanan.batal');
    Route::get('/profil', [PortalController::class, 'profil'])->name('profil');
    Route::put('/profil', [PortalController::class, 'updateProfil'])->name('profil.update');
});

/*
|--------------------------------------------------------------------------
| Panel admin / petugas  (http://127.0.0.1:8000/admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', DashboardController::class)->name('dashboard');

        // Data kendaraan
        Route::get('kendaraan/export', [KendaraanController::class, 'export'])->name('kendaraan.export');
        Route::resource('kendaraan', KendaraanController::class);

        // Data pelanggan
        Route::resource('pelanggan', PelangganController::class)->except('show');

        // Pemesanan
        Route::patch('pemesanan/{pemesanan}/batal', [PemesananController::class, 'batal'])->name('pemesanan.batal');
        Route::patch('pemesanan/{pemesanan}/konfirmasi', [PemesananController::class, 'konfirmasi'])->name('pemesanan.konfirmasi');
        Route::patch('pemesanan/{pemesanan}/tolak', [PemesananController::class, 'tolak'])->name('pemesanan.tolak');
        Route::resource('pemesanan', PemesananController::class)->only(['index', 'create', 'store', 'show']);

        // Pengembalian & denda
        Route::get('pengembalian/hitung-denda', [PengembalianController::class, 'hitungDenda'])->name('pengembalian.hitung-denda');
        Route::resource('pengembalian', PengembalianController::class)->only(['index', 'create', 'store', 'show']);

        // Laporan
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
    });
});
