<?php

use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\MuseumController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('exhibitions.index');
});

Auth::routes();

// Authenticated users: view only
Route::middleware('auth')->group(function () {
    Route::resource('museums', MuseumController::class)->only(['index']);
    Route::resource('exhibitions', ExhibitionController::class)->only(['index']);
});

// Admins only: create, edit, delete
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('museums', MuseumController::class)->except(['index']);
    Route::resource('exhibitions', ExhibitionController::class)->except(['index']);
});
