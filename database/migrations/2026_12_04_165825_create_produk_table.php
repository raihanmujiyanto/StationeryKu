<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Mendefinisikan migrasi untuk membuat tabel produk
return new class extends Migration
{
    // Mendefinisikan migrasi untuk membuat tabel produk
    public function up(): void
    {
        // Membuat tabel produk dengan kolom id, kategori_produk_id, kode_produk, nama, harga, stok, gambar, dan timestamps
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_produk_id')
                  ->constrained('kategori_produk')
                  ->cascadeOnDelete();
            $table->string('kode_produk', 20)->unique();
            $table->string('nama', 150);
            $table->decimal('harga', 10, 2);
            $table->unsignedInteger('stok')->default(0);
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    // Mendefinisikan migrasi untuk menghapus tabel produk
    public function down(): void
    {
        // Menghapus tabel produk jika ada
        Schema::dropIfExists('produk');
    }
};