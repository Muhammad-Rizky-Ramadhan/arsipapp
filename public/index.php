<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);

// Tangkap request
$request = Request::capture();

// Tangani request melalui kernel
$response = $kernel->handle($request);

// Pastikan response berupa string atau JSON
if (method_exists($response, 'getContent')) {
    // Jika response sudah valid, langsung kirim
    $response->send();
} else {
    // Jika response bukan Response object (misal error di controller)
    echo json_encode($response);
}

$kernel->terminate($request, $response);
