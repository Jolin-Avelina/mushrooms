<?php

use App\Http\Controllers\CapController;
use App\Http\Controllers\CatController;
use App\Http\Controllers\MushroomController;
use App\Models\Mushroom;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mushrooms',[MushroomController::class,'index'])->name('mushrooms.index');
Route::get('/mushrooms/{id}',[MushroomController::class,'info'])->where('id', '[0-9]+')->name('mushrooms.info');
Route::get('/mushrooms/search',[MushroomController::class,'search'])->name('mushrooms.search');
Route::get('/mushrooms/searchCap',[CapController::class,'searchCap'])->name('cap.search');
// Route::get('/mushrooms/search',[MushroomController::class,'searchName'])->name('mushrooms.searchName');
// Route::get('/mushrooms/filter',[MushroomController::class,'search'])->name('mushrooms.search');

