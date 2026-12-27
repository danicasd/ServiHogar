<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BookingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas de autenticación
|--------------------------------------------------------------------------
*/

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/*
|--------------------------------------------------------------------------
| API de categorías - ServiHogar
|--------------------------------------------------------------------------
*/

Route::get('/categories', [CategoryController::class, 'index']);

Route::get('/categories/{category}', [CategoryController::class, 'show']);

Route::post('/categories', [CategoryController::class, 'store']);

/*
|--------------------------------------------------------------------------
| API de servicios - ServiHogar
|--------------------------------------------------------------------------
*/

Route::get('/services', [ServiceController::class, 'index']);

Route::get('/services/{service}', [ServiceController::class, 'show']);

Route::post('/services', [ServiceController::class, 'store']);

/*
|--------------------------------------------------------------------------
| API de reservaciones - ServiHogar
|--------------------------------------------------------------------------
*/

Route::get('/bookings', [BookingController::class, 'index']);

Route::get('/bookings/{booking}', [BookingController::class, 'show']);

Route::post('/bookings', [BookingController::class, 'store']);