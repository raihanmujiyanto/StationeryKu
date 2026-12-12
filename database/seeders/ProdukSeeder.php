<?php

namespace Database\Seeders;

use App\Models\KategoriProduk;
use App\Models\Produk;
use Illuminate\Database\Seeder;

//Seeder untuk mengisi data awal produk
class ProdukSeeder extends Seeder
{
    // Fungsi untuk menjalankan seeder produk
    public function run(): void
    {
        // 1) Data dummy: 3 produk spesifik dibuat secara manual
        $alatTulis = KategoriProduk::where('nama_kategori', 'Alat Tulis')->first();
        $buku      = KategoriProduk::where('nama_kategori', 'Buku & Kertas')->first();

        // Membuat entri produk pertama dengan kategori "Alat Tulis"
        Produk::create([
            'kategori_produk_id' => $alatTulis->id,
            'kode_produk'        => 'STK-001',
            'nama'               => 'Pulpen Gel Hitam 0.5mm',
            'harga'              => 5000,
            'stok'               => 20,
            'gambar'             => null,
        ]);

        // Membuat entri produk kedua dengan kategori "Buku & Kertas"
        Produk::create([
            'kategori_produk_id' => $buku->id,
            'kode_produk'        => 'STK-002',
            'nama'               => 'Buku Catatan Hardcover A5',
            'harga'              => 25000,
            'stok'               => 12,
            'gambar'             => null,
        ]);

        // Membuat entri produk ketiga dengan kategori "Alat Tulis" dan stok 0
        Produk::create([
            'kategori_produk_id' => $alatTulis->id,
            'kode_produk'        => 'STK-003',
            'nama'               => 'Stabilo Pastel Set 4 Warna',
            'harga'              => 32000,
            'stok'               => 0,
            'gambar'             => null,
        ]);

        // 2) Data dummy tambahan: 15 produk acak dibuat menggunakan factory
        Produk::factory()->count(15)->create();
    }
}