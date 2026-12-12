<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Mendefinisikan migrasi untuk membuat tabel cache dan cache_locks
return new class extends Migration
{
    // Mendefinisikan migrasi untuk membuat tabel cache dan cache_locks
    public function up(): void
    {
        // Membuat tabel cache dengan kolom key, value, dan expiration
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        // Membuat tabel cache_locks dengan kolom key, owner, dan expiration
        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });
    }

    // Mendefinisikan migrasi untuk menghapus tabel cache dan cache_locks
    public function down(): void
    {
        // Menghapus tabel cache dan cache_locks jika ada
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
