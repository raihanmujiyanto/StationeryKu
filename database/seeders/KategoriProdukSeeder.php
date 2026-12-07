<?php

namespace Database\Seeders;

use App\Models\KategoriProduk;
use Illuminate\Database\Seeder;

// Seeder untuk mengisi data awal kategori produk
class KategoriProdukSeeder extends Seeder
{
    // Fungsi untuk menjalankan seeder kategori produk
    public function run(): void
    {
        // Daftar kategori produk yang akan diisi ke dalam tabel kategori_produk
        $daftarKategori = [
            'Alat Tulis',
            'Buku & Kertas',
            'Perlengkapan Kantor',
            'Alat Gambar',
            'Map & Penyimpanan',
        ];

        // Looping melalui daftar kategori dan membuat entri baru di tabel kategori_produk
        foreach ($daftarKategori as $nama) {
            KategoriProduk::create(['nama_kategori' => $nama]);
        }
    }
}