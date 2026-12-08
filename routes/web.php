<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\KategoriProdukController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Auth;

// ===== POV USER ===== //
// Route untuk menampilkan halaman beranda
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
// Route untuk menampilkan halaman katalog produk
Route::get('/katalog', [HomeController::class, 'katalog'])->name('user.katalog');

// ===== KHUSUS USER / PEMBELI (wajib login DAN role user) ===== //
Route::get('/keranjang', [HomeController::class, 'keranjang'])
    ->middleware(['auth', 'role:user'])
    ->name('user.keranjang');

// Route untuk menampilkan halaman dashboard pengguna
Route::get('/dashboard', function () {
    // Jika pengguna yang login adalah admin, maka diarahkan ke halaman dashboard admin
    if(Auth::user()->isAdmin()) {
        // Jika pengguna yang login adalah admin, maka diarahkan ke halaman dashboard admin
        return redirect()->route('admin.dashboard');
    }

    // Jika pengguna yang login adalah user biasa, maka diarahkan ke halaman beranda
    return redirect()->route('user.beranda');
    // Jika pengguna yang login adalah user biasa, maka diarahkan ke halaman beranda
})->middleware(['auth'])->name('dashboard'); 

// Route untuk menampilkan halaman profil pengguna
Route::middleware('auth')->group(function () {
    // Route untuk menampilkan halaman edit profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route untuk memperbarui data profil pengguna
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route untuk menghapus akun pengguna
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
    
// ===== POV ADMIN ===== //
// Route group untuk admin dengan prefix 'admin' dan nama route 'admin.'
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // Route untuk menampilkan halaman dashboard admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Route untuk menampilkan halaman data produk admin
    Route::resource('produk', ProdukController::class);
    // Route untuk menampilkan halaman data kategori produk admin
    Route::resource('kategori', KategoriProdukController::class)->except('show');
    // Route untuk menampilkan halaman data pengguna admin
    Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna.index');
});

// Route group untuk admin dengan prefix 'admin' dan nama route 'admin.'
require __DIR__.'/auth.php';
