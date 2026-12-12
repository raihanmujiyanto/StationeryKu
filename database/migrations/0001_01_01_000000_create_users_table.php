<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Mendefinisikan migrasi untuk membuat tabel users, password_reset_tokens, dan sessions
return new class extends Migration
{
    // Mendefinisikan migrasi untuk membuat tabel users, password_reset_tokens, dan sessions
    public function up(): void
    {
        // Membuat tabel users dengan kolom id, name, email, email_verified_at, password, remember_token, dan timestamps
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        // Membuat tabel password_reset_tokens dengan kolom email, token, dan created_at
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Membuat tabel sessions dengan kolom id, user_id, ip_address, user_agent, payload, dan last_activity
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    // Mendefinisikan migrasi untuk menghapus tabel users, password_reset_tokens, dan sessions
    public function down(): void
    {
        // Menghapus tabel users, password_reset_tokens, dan sessions jika ada
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
