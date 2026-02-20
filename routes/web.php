<?php

use App\Http\Controllers\ParkingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ParkingController::class, 'index'])->name('parking.index');
Route::post('/store', [ParkingController::class, 'store'])->name('parking.store');
Route::get('/search', [ParkingController::class, 'search'])->name('parking.search');