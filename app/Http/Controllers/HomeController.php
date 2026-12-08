<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class HomeController extends Controller
{
    // fungsi untuk menampilkan halaman beranda
    public function beranda()
    {
        // untuk menampilkan halaman beranda
        return view('user.home');
    }

    // fungsi untuk menampilkan halaman katalog produk
    public function katalog()
    {
        $produk = Produk::with('kategoriProduk')->latest()->get();

        // untuk mennampilkan halaman katalog produk, dan mengirim data produk ke view katalog
        return view('user.produk.katalog', compact('produk'));
    }

    // fungsi untuk menampilkan halaman keranjang belanja
    public function keranjang()
    {
        // untuk menampilkan halaman keranjang belanja 
        return view('user.keranjang');
    }
}