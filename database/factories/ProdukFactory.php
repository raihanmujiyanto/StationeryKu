<?php

namespace Database\Factories;

use App\Models\KategoriProduk;
use Illuminate\Database\Eloquent\Factories\Factory;

// Mendefinisikan factory untuk model Produk
class ProdukFactory extends Factory
{
    // Mendefinisikan model yang digunakan oleh factory ini
    protected $model = \App\Models\Produk::class;
    public function definition(): array
    {
        // Menghasilkan data acak untuk setiap kolom pada tabel produk
        return [
            // Mengambil id kategori produk secara acak dari tabel kategori_produk
            'kategori_produk_id' => KategoriProduk::inRandomOrder()->value('id'),
            'kode_produk'        => 'STK-' . fake()->unique()->numberBetween(100, 999),
            'nama'               => fake()->randomElement(['Pulpen Gel', 'Buku Tulis', 'Spidol', 'Stabilo', 'Map Kancing', 'Penggaris'])
                                    . ' ' . fake()->randomElement(['Hitam', 'Biru', 'Pastel', 'A5', 'Mini', 'Premium'])
                                    . ' ' . fake()->city(),
            'harga'              => fake()->numberBetween(2, 50) * 1000,
            'stok'               => fake()->numberBetween(0, 15),
            'gambar'             => null,
        ];
    }
}