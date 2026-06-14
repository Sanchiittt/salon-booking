<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\ServiceController;

Route::get('/services', [ServiceController::class, 'index']);
Route::get('/services/create', [ServiceController::class, 'create']);
Route::post('/services', [ServiceController::class, 'store']);
Route::get('/services/delete/{id}', [ServiceController::class, 'delete']);


Route::get('/book', [BookingController::class, 'create']);
Route::post('/book', [BookingController::class, 'store']);
Route::get('/admin/bookings', [BookingController::class, 'index']);