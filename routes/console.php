<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

// Mendaftarkan perintah Artisan 'inspire' untuk menampilkan kutipan inspiratif
Artisan::command('inspire', function () {
    // Menampilkan kutipan inspiratif menggunakan fungsi Inspiring::quote()
    $this->comment(Inspiring::quote());
    // Menentukan tujuan dari perintah ini sebagai 'Display an inspiring quote'
})->purpose('Display an inspiring quote');
