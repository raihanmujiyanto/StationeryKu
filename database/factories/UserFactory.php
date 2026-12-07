<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

// Mendefinisikan factory untuk model User
class UserFactory extends Factory
{
    // Mendefinisikan model yang digunakan oleh factory ini
    protected static ?string $password;

    // Mendefinisikan model yang digunakan oleh factory ini
    protected $model = \App\Models\User::class;
    // "Cetakan" satu data user palsu.
    public function definition(): array
    {
        // Menghasilkan data acak untuk setiap kolom pada tabel users
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    // Mendefinisikan state untuk user yang belum diverifikasi emailnya
    public function unverified(): static
    {
        // Mengubah state email_verified_at menjadi null untuk menandakan bahwa user belum diverifikasi
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
