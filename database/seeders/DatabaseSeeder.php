<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// Seeder utama untuk menjalankan seeder lainnya
class DatabaseSeeder extends Seeder
{
    // Fungsi untuk menjalankan seeder lainnya
    public function run(): void
    {
        // Memanggil seeder KategoriProdukSeeder dan ProdukSeeder untuk mengisi data awal
        $this->call([
            // Memanggil seeder UserSeeder untuk mengisi data pengguna awal
            UserSeeder::class,
            // Memanggil seeder KategoriProdukSeeder untuk mengisi data kategori produk awal
            KategoriProdukSeeder::class,
            // Memanggil seeder ProdukSeeder untuk mengisi data produk awal
            ProdukSeeder::class,
        ]);
    }
}