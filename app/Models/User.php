<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Model User yang mewakili tabel 'users' dalam database
class User extends Authenticatable
{
    // use HasFactory, Notifiable; trait untuk memudahkan pembuatan factory model dan notifikasi
    use HasFactory, Notifiable;

    // Nama tabel yang digunakan oleh model ini
    protected $table = 'users';

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    // Fungsi untuk memeriksa apakah pengguna memiliki peran sebagai admin
    public function isAdmin(): bool
    {
        // Mengembalikan true jika peran pengguna adalah 'admin', sebaliknya false
        return $this->role === 'admin';
    }

    // Kolom-kolom yang harus disembunyikan saat model diubah menjadi array atau JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Kolom-kolom yang harus dikonversi ke tipe data tertentu
    protected function casts(): array
    {
        // Kolom email_verified_at dikonversi ke tipe data datetime, dan password dikonversi ke tipe data hashed
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
