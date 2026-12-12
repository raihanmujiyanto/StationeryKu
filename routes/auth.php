<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

// Route group untuk otentikasi pengguna, termasuk registrasi, login, reset password, dan verifikasi email
Route::middleware('guest')->group(function () {
    // Route untuk menampilkan halaman registrasi pengguna
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    // Route untuk menangani permintaan registrasi pengguna baru
    Route::post('register', [RegisteredUserController::class, 'store']);

    // Route untuk menampilkan halaman login pengguna
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    // Route untuk menangani permintaan login pengguna
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // Route untuk menampilkan halaman lupa password
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    // Route untuk menangani permintaan reset password pengguna
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    // Route untuk menampilkan halaman reset password dengan token
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    // Route untuk menangani permintaan reset password pengguna
    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

// Route group untuk pengguna yang sudah terautentikasi, termasuk verifikasi email, konfirmasi password, dan logout
Route::middleware('auth')->group(function () {
    // Route untuk menampilkan halaman verifikasi email pengguna
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    // Route untuk menangani permintaan verifikasi email pengguna dengan ID dan hash
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    // Route untuk menangani permintaan pengiriman ulang email verifikasi
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

        // Route untuk menampilkan halaman konfirmasi password pengguna
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    // Route untuk menangani permintaan konfirmasi password pengguna
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    // Route untuk menangani permintaan pembaruan password pengguna
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    // Route untuk menangani permintaan logout pengguna
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
