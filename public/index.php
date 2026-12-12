<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// untuk menampilkan halaman maintenance jika file maintenance.php ada di folder storage/framework
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    // mengambil file maintenance.php untuk menampilkan halaman maintenance
    require $maintenance;
}

// untuk menampilkan halaman error jika file autoload.php tidak ada di folder vendor
if (!file_exists($autoload = __DIR__.'/../vendor/autoload.php')) {
    // menampilkan halaman error jika file autoload.php tidak ada di folder vendor
    require __DIR__.'/../bootstrap/maintenance.php';
}
// mengambil file autoload.php untuk memuat semua dependensi yang dibutuhkan oleh aplikasi
require __DIR__.'/../vendor/autoload.php';

// membuat instance aplikasi Laravel
$app = require_once __DIR__.'/../bootstrap/app.php';

// menangani request HTTP yang masuk dan mengirimkan response ke browser
$app->handleRequest(Request::capture());
