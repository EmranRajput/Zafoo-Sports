<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/custom-services', 'custom-services')->name('custom-services');
