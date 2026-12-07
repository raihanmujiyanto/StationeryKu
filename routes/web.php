<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\KategoriProdukController;

// ===== POV USER ===== //
// Route untuk menampilkan halaman beranda
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
// Route untuk menampilkan halaman katalog produk
Route::get('/katalog', [HomeController::class, 'katalog'])->name('user.katalog');

// ===== POV ADMIN ===== //
// Route group untuk admin dengan prefix 'admin' dan nama route 'admin.'
Route::prefix('admin')->name('admin.')->group(function () {
    // Route untuk menampilkan halaman dashboard admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Route untuk menampilkan halaman data produk admin
    Route::resource('produk', ProdukController::class);
    // Route untuk menampilkan halaman data kategori produk admin
    Route::resource('kategori', KategoriProdukController::class)->except('show');

});