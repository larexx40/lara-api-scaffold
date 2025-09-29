<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "Hello, World!, Welcome to Auth API Service";
});

//v1 routes
Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        require __DIR__ . '/v1/auth.php';
    });
    // Route::prefix('users')->group(function () {
    //     require __DIR__ . '/v1/users.php';
    // });
    // Route::prefix('merchants')->group(function () {
    //     require __DIR__ . '/v1/merchants.php';
    // });
});

// v2 routes
// Route::prefix('v2')->group(function () {
//     require __DIR__ . '/v2/auth.php';
//     require __DIR__ . '/v2/users.php';
//     require __DIR__ . '/v2/merchants.php';
// });
