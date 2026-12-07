<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriProduk extends Model
{
    // Nama tabel yang digunakan oleh model ini
    protected $table = 'kategori_produk';

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = ['nama_kategori'];

    // Relasi one-to-many dengan model Produk
    public function produk()
    {
        // Mengembalikan relasi one-to-many antara KategoriProduk dan Produk
        return $this->hasMany(Produk::class);
    }
}