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
            UserSeeder::class,
            KategoriProdukSeeder::class,
            ProdukSeeder::class,
        ]);
    }
}