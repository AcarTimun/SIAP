<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\SesiLiveController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route(Auth::user()->berandaRoute())
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'prosesLogin'])->name('loginProses');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('karyawan')->name('karyawan.')->middleware('role:karyawan')->group(function () {
        Route::get('/beranda', [BerandaController::class, 'karyawan'])->name('beranda');

        Route::get('/absensi', [AbsensiController::class, 'indexAbsensi'])->name('absensi');
        Route::post('/absensi/masuk', [AbsensiController::class, 'checkIn'])->name('absensiMasuk');
        Route::post('/absensi/pulang', [AbsensiController::class, 'checkOut'])->name('absensiPulang');

        Route::get('/sesiLive', [SesiLiveController::class, 'indexKaryawan'])->name('sesiLive');

        Route::get('/penjualan/create', [PenjualanController::class, 'createPenjualan'])->name('penjualanCreate');
        Route::post('/penjualan', [PenjualanController::class, 'storePenjualan'])->name('penjualanStore');
        Route::get('/penjualan/berhasil', [PenjualanController::class, 'berhasil'])->name('penjualanBerhasil');
        Route::get('/penjualan/riwayat', [PenjualanController::class, 'riwayatPenjualan'])->name('penjualanRiwayat');
        Route::get('/penjualan/detail/{sesi}', [PenjualanController::class, 'detailPenjualan'])->name('penjualanDetail');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/beranda', [BerandaController::class, 'admin'])->name('beranda');

        Route::get('/karyawan', [KaryawanController::class, 'indexKaryawan'])->name('karyawan');
        Route::post('/karyawan', [KaryawanController::class, 'storeKaryawan'])->name('karyawanStore');
        Route::put('/karyawan/{user}', [KaryawanController::class, 'updateKaryawan'])->name('karyawanUpdate');
        Route::get('/karyawan/absensi', [KaryawanController::class, 'getAbsensiKaryawan'])->name('karyawanAbsensi');

        Route::get('/sesiLive', [SesiLiveController::class, 'indexSesiLive'])->name('sesiLive');
        Route::post('/sesiLive', [SesiLiveController::class, 'storeSesiLive'])->name('sesiLiveStore');
        Route::put('/sesiLive/{sesi}', [SesiLiveController::class, 'updateSesiLive'])->name('sesiLiveUpdate');

        Route::get('/produk', [ProdukController::class, 'indexProduk'])->name('produk');
        Route::post('/produk', [ProdukController::class, 'storeProduk'])->name('produkStore');
        Route::put('/produk/{produk}', [ProdukController::class, 'updateProduk'])->name('produkUpdate');
        Route::patch('/produk/{produk}/status', [ProdukController::class, 'toggleStatus'])->name('produkStatus');

        Route::get('/stok', [ProdukController::class, 'indexStok'])->name('stok');
        Route::get('/stok/barangMasuk', [ProdukController::class, 'createBarangMasuk'])->name('barangMasuk');
        Route::post('/stok/barangMasuk', [ProdukController::class, 'storeBarangMasuk'])->name('barangMasukStore');
        Route::get('/stok/penyesuaianStok', [ProdukController::class, 'createPenyesuaianStok'])->name('penyesuaianStok');
        Route::post('/stok/penyesuaianStok', [ProdukController::class, 'storePenyesuaianStok'])->name('penyesuaianStokStore');

        Route::get('/penjualan', [PenjualanController::class, 'indexAdmin'])->name('penjualan');
        Route::get('/penjualan/detail/{sesi}/{user}', [PenjualanController::class, 'detailAdmin'])->name('penjualanDetail');

        Route::get('/laporan', [LaporanController::class, 'getLaporan'])->name('laporan');
        Route::get('/laporan/export', [LaporanController::class, 'exportLaporan'])->name('laporanExport');
    });

    Route::prefix('pemilik')->name('pemilik.')->middleware('role:pemilik_usaha')->group(function () {
        Route::get('/beranda', [BerandaController::class, 'pemilik'])->name('beranda');
        Route::get('/laporan', [LaporanController::class, 'getLaporan'])->name('laporan');
    });
});
