<?php

use App\Http\Controllers\OverviewController;
use App\Http\Controllers\TimeEntryController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::view('/','welcome')->name('welcome');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

Route::prefix('auth')->name('auth.')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::get('/password/reset', 'passwordReset')->name('password.reset');

    Route::post('/login', 'onLogin')->name('onLogin');
    Route::post('/password/reset', 'onPasswordReset')->name('onPassword.reset');
});

Route::prefix('zeiteingabe')->name('zeiteingabe.')->controller(TimeEntryController::class)->group(function () {
   Route::get('/', 'showTimeEntry')->name('einzeigen');
   Route::get("/{year}/{month}/{date}",'getWorkEntryByDate')->name('geben');


   Route::post('/create', 'createTimeEntry')->name('erstellen');
});


Route::prefix('uebersicht')->name('uebersicht.')->controller(OverviewController::class)->group(function () {
    Route::get('/', 'showAllYears')->name('anzeigen');

//    Route::post('/delete', 'deleteTimeEntry')->name('loacheArbeitszeit');
});

Route::prefix('api/')->name('arbeitszeiten.')->controller(OverviewController::class)->group(function () {
    Route::get('working-times/{year}/{month}', 'getWorkHours')->name('geben');
});
Route::prefix('api/')->name('workEnrty.')->controller(TimeEntryController::class)->group(function () {
    Route::delete('zeiteingabe/{year}/{month}/{date}', 'deleteWorkEntry')->name('delete');
});
