<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

//  Middleware untuk memeriksa peran pengguna sebelum mengakses rute tertentu
class RoleMiddleware
{
    // Fungsi untuk menangani permintaan HTTP dan memeriksa peran pengguna
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Memeriksa apakah pengguna yang sedang login memiliki peran yang sesuai dengan peran yang diharapkan
        if ($request->user()->role !== $role) {
            // Jika peran pengguna tidak sesuai, maka akan mengembalikan respons 403 Forbidden dengan pesan yang sesuai
            abort(403, 'Halaman ini khusus untuk ' . $role . '.');
        }

        // Jika peran pengguna sesuai, maka permintaan akan diteruskan ke middleware berikutnya atau ke rute yang diminta
        return $next($request);
    }
}