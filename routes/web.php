<?php

use App\Http\Controllers\CapController;
use App\Http\Controllers\CatController;
use App\Http\Controllers\MushroomController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mushrooms', [MushroomController::class, 'index'])->name('mushrooms.index');
Route::get('/mushrooms/search', [MushroomController::class, 'search'])->name('mushrooms.search');
Route::get('/mushrooms/{id}', [MushroomController::class, 'info'])
    ->where('id', '[0-9]+')
    ->name('mushrooms.info');
