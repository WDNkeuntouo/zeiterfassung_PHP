<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\zeiteingabeController;
use Illuminate\Support\Facades\Route;

Route::view('/','welcome')->name('welcome');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

Route::prefix('auth')->name('auth.')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::get('/password/reset', 'passwordReset')->name('password.reset');

    Route::post('/login', 'onLogin')->name('onLogin');
    Route::post('/password/reset', 'onPasswordReset')->name('onPassword.reset');
});

Route::prefix('zeiteingabe')->name('zeiteingabe')->controller(zeiteingabeController::class)->group(function () {
   Route::get('/', 'zeiteingabe')->name('show');
});
