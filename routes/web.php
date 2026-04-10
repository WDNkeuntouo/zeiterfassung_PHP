<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::view('/','welcome')->name('welcome');

Route::view('/projects', 'projects');

Route::prefix('auth')->name('auth.')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::get('/password/reset', 'resetPassword')->name('password.reset');

    Route::post('/login', 'onLogin')->name('onLogin');
    Route::post('/password/reset', 'onResetPassword')->name('onPassword.reset');
});
