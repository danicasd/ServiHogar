<?php

use Illuminate\Support\Facades\Route;

// Página principal
Route::get('/', function () {
    return view('home');
})->name('home');

// Inicio de sesión
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Registro de usuarios
Route::get('/register', function () {
    return view('auth.register');
})->name('register');
