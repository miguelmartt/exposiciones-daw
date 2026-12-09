<?php

use App\Http\Controllers\IvaController;
use App\Http\Controllers\LibroController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'inicio');

// ORM: el problema N+1 y su solución
Route::get('/sin-eager', [LibroController::class, 'sinEager']);
Route::get('/con-eager', [LibroController::class, 'conEager']);

// Service Container: la calculadora se inyecta sola en el controlador
Route::get('/iva/{base}', IvaController::class)->where('base', '[0-9]+(\.[0-9]+)?');

// Middleware: el portero revisa la edad antes de dejar pasar
Route::view('/discoteca', 'discoteca')->middleware('portero');
