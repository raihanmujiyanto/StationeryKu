<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk menambahkan kolom 'role' pada tabel 'users'
return new class extends Migration
{
    // Menjalankan migrasi untuk menambahkan kolom 'role' pada tabel 'users'
    public function up(): void
    {
        // Mengubah tabel 'users' untuk menambahkan kolom 'role'
        Schema::table('users', function (Blueprint $table) {
            // Menambahkan kolom 'role' dengan tipe enum yang memiliki nilai 'admin' dan 'user', serta default 'user'
            $table->enum('role', ['admin', 'user'])
            // Menentukan nilai default dari kolom 'role' sebagai 'user'
                ->default('user')
                ->after('email');
        });
    }

    // Membatalkan migrasi dengan menghapus kolom 'role' dari tabel 'users'
    public function down(): void
    {
        // Mengubah tabel 'users' untuk menghapus kolom 'role'
        Schema::table('users', function (Blueprint $table) {
            // 
            $table->dropColumn('role');
        });
    }
};