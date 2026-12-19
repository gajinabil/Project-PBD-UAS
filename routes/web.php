<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\MarginPenjualanController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\ReturController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\KartuStokController;

// Halaman awal
Route::get('/', function () {
    return redirect('/login');
});

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index']);

// Master Data
Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');
Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');
Route::delete('/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');
Route::get('/vendor', [VendorController::class, 'index'])->name('vendor.index');
Route::get('/vendor/create', [VendorController::class, 'create'])->name('vendor.create');
Route::post('/vendor', [VendorController::class, 'store'])->name('vendor.store');
Route::get('/vendor/{id}/edit', [VendorController::class, 'edit'])->name('vendor.edit');
Route::put('/vendor/{id}', [VendorController::class, 'update'])->name('vendor.update');
Route::delete('/vendor/{id}', [VendorController::class, 'destroy'])->name('vendor.destroy');
Route::get('/satuan', [SatuanController::class, 'index'])->name('satuan.index');
Route::post('/satuan', [SatuanController::class, 'store'])->name('satuan.store');
Route::put('/satuan/{id}', [SatuanController::class, 'update'])->name('satuan.update');
Route::delete('/satuan/{id}', [SatuanController::class, 'destroy'])->name('satuan.destroy');
Route::get('/satuan/{id}/edit', [SatuanController::class, 'edit'])->name('satuan.edit');
Route::get('/user', [UserController::class, 'index'])->name('user.index');
Route::post('/user', [UserController::class, 'store'])->name('user.store');
Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');
Route::get('/role', [RoleController::class, 'index'])->name('role.index');
Route::get('/margin', [MarginPenjualanController::class, 'index'])->name('margin-penjualan.index');

// Transaksi

// Pengadaan
Route::get('/pengadaan', [PengadaanController::class, 'index'])->name('pengadaan.index');
Route::get('/pengadaan/create', [PengadaanController::class, 'create'])->name('pengadaan.create');
Route::post('/pengadaan', [PengadaanController::class, 'store'])->name('pengadaan.store');
Route::get('/pengadaan/{id}/edit', [PengadaanController::class, 'edit'])->name('pengadaan.edit');
Route::put('/pengadaan/{id}', [PengadaanController::class, 'update'])->name('pengadaan.update');
Route::delete('/pengadaan/{id}', [PengadaanController::class, 'destroy'])->name('pengadaan.destroy');

// Penerimaan
Route::get('/penerimaan', [PenerimaanController::class, 'index'])->name('penerimaan.index');
Route::post('/penerimaan', [PenerimaanController::class, 'store'])->name('penerimaan.store');
Route::get('/penerimaan/{idpengadaan}/detail', [PenerimaanController::class, 'detail'])->name('penerimaan.detail');

Route::get('/retur', [ReturController::class, 'index'])->name('retur.index');

// Penjualan
Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
Route::get('/penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');

    // Persediaan
Route::get('/kartu-stok', [KartuStokController::class, 'index'])->name('kartu-stok.index');
