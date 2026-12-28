<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::view('/enviroment-hub', 'enviroment-hub')->name('enviroment-hub');
Route::view('/enviroment-page', 'enviroment-page')->name('enviroment-page');

Route::view('/interactables-hub', 'interactables-hub')->name('interactables-hub');
Route::view('/interactables-page', 'interactables-page')->name('interactables-page');

Route::view('/monsters-hub', 'monsters-hub')->name('monsters-hub');
Route::view('/monsters-page', 'monsters-page')->name('monsters-page');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
