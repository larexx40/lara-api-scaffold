<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Auth\AuthController;

// Route::prefix('v1/auth')->controller(AuthController::class)->group(function () {
Route::controller(AuthController::class)->group(function () {
    Route::post('signup', 'register');
    Route::post('login', 'login');
    Route::post('refresh', 'refresh');
    Route::post('logout', 'logout')->middleware('auth:api');
    Route::post('forgot-password', 'forgotPassword');
    Route::post('reset-password', 'resetPassword');
    Route::post('verify-account', 'verifyAccount');
    Route::post('refresh-token', 'refreshToken');
    Route::post('request-otp', 'newOtp');
});
