<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::view('/enviroment-hub', 'enviroment-hub')->name('enviroment-hub');
Route::view('/enviroment-page', 'enviroment-page')->name('enviroment-page');

Route::view('/interactables-hub', 'interactables-hub')->name('interactables-hub');
Route::view('/interactables-page', 'interactables-page')->name('interactables-page');

Route::view('/monsters-hub', 'monsters-hub')->name('monsters-hub');
Route::view('/monsters-page', 'monsters-page')->name('monsters-page');

Route::view('/drones-hub', 'drones-hub')->name('drones-hub');
Route::view('/drones-page', 'drones-page')->name('drones-page');

Route::view('/items-hub', 'items-hub')->name('items-hub');
Route::view('/items-page', 'items-page')->name('items-page');

Route::view('/survivors-hub', 'survivors-hub')->name('survivors-hub');
Route::view('/survivors-page', 'survivors-page')->name('survivors-page');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
