<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

// Seeder untuk mengisi data awal pengguna
class UserSeeder extends Seeder
{
    // Fungsi untuk menjalankan seeder pengguna
    public function run(): void
    {
        // Akun penjual / admin
        User::create([
            'name'     => 'Admin StationeryKu',
            'email'    => 'admin@stationeryku.test',
            'password' => 'password',
            'role'     => 'admin',
        ]);

        // Akun pembeli / user biasa
        User::create([
            'name'     => 'Budi Pembeli',
            'email'    => 'user@stationeryku.test',
            'password' => 'password',
            'role'     => 'user',
        ]);
    }
}