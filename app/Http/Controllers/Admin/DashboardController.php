<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use App\Models\Produk;

class DashboardController extends Controller
{
    // fungsi untuk menampilkan halaman dashboard admin
    public function index()
    {
        $totalProduk    = Produk::count();
        $produkTersedia = Produk::where('stok', '>', 0)->count();
        $produkHabis    = Produk::where('stok', 0)->count();
        $totalKategori  = KategoriProduk::count();

        // mengirim data ke view dashboard admin
        return view('admin.dashboard', compact(
            'totalProduk', 'produkTersedia', 'produkHabis', 'totalKategori'
        ));
    }
}