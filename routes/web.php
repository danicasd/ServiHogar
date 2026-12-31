<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Página principal
Route::get('/', function () {
    return view('home');
})->name('home');

// Rutas exclusivas para visitantes
Route::middleware('guest')->group(function () {

    // Mostrar formulario de inicio de sesión
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // Procesar inicio de sesión
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.authenticate');

    // Mostrar formulario de registro
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    // Procesar registro
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');

});

// Rutas exclusivas para usuarios autenticados
Route::middleware('auth')->group(function () {

    // Panel privado del cliente
    Route::get('/dashboard', function () {
        return view('cliente.dashboard');
    })->name('dashboard');

    // Cerrar sesión
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});