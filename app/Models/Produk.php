<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    // use HasFactory trait untuk memudahkan pembuatan factory model
    use HasFactory;

    // Nama tabel yang digunakan oleh model ini
    protected $table = 'produk';

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'kategori_produk_id',
        'kode_produk',
        'nama',
        'harga',
        'stok',
        'gambar',
    ];

    // Setiap produk dimiliki oleh satu kategori produk
    public function kategoriProduk()
    {
        // Relasi many-to-one dengan model KategoriProduk
        return $this->belongsTo(KategoriProduk::class);
    }

    // Aksesori untuk mendapatkan URL gambar produk
    public function getGambarUrlAttribute(): string
    {
        // Jika kolom gambar kosong, kembalikan URL gambar dummy, jika tidak, kembalikan URL gambar yang disimpan di storage
        if (! $this->gambar) {
            return 'https://dummyimage.com/450x300/dee2e6/6c757d.jpg';
        }

        // Mengembalikan URL gambar produk yang disimpan di storage
        return asset('storage/' . $this->gambar);
    }

}