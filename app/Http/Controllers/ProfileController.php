<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    // fungsi untuk menampilkan halaman edit profil pengguna
    public function edit(Request $request): View
    {
        // mengirim data pengguna yang sedang login ke view edit profil
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    // fungsi untuk memperbarui data profil pengguna
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // memperbarui data pengguna yang sedang login dengan data yang telah divalidasi dari form edit profil
        $request->user()->fill($request->validated());

        // Jika email pengguna diubah, maka kolom email_verified_at diatur menjadi null untuk menandakan bahwa email perlu diverifikasi ulang
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        // menyimpan perubahan data pengguna ke database
        $request->user()->save();

        // mengalihkan ke halaman edit profil dengan pesan sukses
        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    // fungsi untuk menghapus akun pengguna
    public function destroy(Request $request): RedirectResponse
    {
        // validasi password pengguna sebelum menghapus akun
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        // mengambil data pengguna yang sedang login
        $user = $request->user();

        // menghapus akun pengguna dari database dan melakukan logout
        Auth::logout();

        // menghapus akun pengguna dari database
        $user->delete();

        // menghapus sesi pengguna dan mengalihkan ke halaman beranda
        $request->session()->invalidate();
        // menghapus token sesi pengguna untuk mencegah penyalahgunaan sesi
        $request->session()->regenerateToken();

        // mengalihkan ke halaman beranda setelah akun dihapus
        return Redirect::to('/');
    }
}
