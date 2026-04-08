<?php

use Illuminate\Support\Facades\Route;

Route::view('/', view('welcome'));

Route::view('/projets', 'projects');
