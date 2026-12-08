<?php

use App\Http\Controllers\SpotCheckinController;
use App\Http\Controllers\SpotController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SpotController::class, 'overview'])->name('home');
Route::get('/spots', [SpotController::class, 'index'])->name('spots.index');
Route::get('/spots/create', [SpotController::class, 'create'])->name('spots.create');
Route::post('/spots', [SpotController::class, 'store'])->name('spots.store');
Route::get('/spots/{spot}', [SpotController::class, 'show'])->name('spots.show');

Route::get('/checkins', [SpotCheckinController::class, 'index'])->name('checkins.index');
Route::post('/checkins', [SpotCheckinController::class, 'storeFromFeed'])->name('checkins.store_feed');
Route::post('/spots/{spot}/checkins', [SpotCheckinController::class, 'store'])->name('spots.checkins.store');
