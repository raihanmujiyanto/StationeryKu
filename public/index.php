<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// untuk menampilkan halaman maintenance jika file maintenance.php ada di folder storage/framework
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// untuk menampilkan halaman error jika file autoload.php tidak ada di folder vendor
if (!file_exists($autoload = __DIR__.'/../vendor/autoload.php')) {
    require __DIR__.'/../bootstrap/maintenance.php';
}
require __DIR__.'/../vendor/autoload.php';

// membuat instance aplikasi Laravel
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
