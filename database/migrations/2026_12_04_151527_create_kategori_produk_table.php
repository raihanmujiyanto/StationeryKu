<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Mendefinisikan migrasi untuk membuat tabel kategori_produk
return new class extends Migration
{
    // Mendefinisikan migrasi untuk membuat tabel kategori_produk
    public function up(): void
    {
        // Membuat tabel kategori_produk dengan kolom id, nama_kategori, dan timestamps
        Schema::create('kategori_produk', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori', 100);
            $table->timestamps();
        });
    }

    // Mendefinisikan migrasi untuk menghapus tabel kategori_produk
    public function down(): void
    {
        // Menghapus tabel kategori_produk jika ada
        Schema::dropIfExists('kategori_produk');
    }
};