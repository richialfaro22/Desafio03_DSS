<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CanchaController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\TipoCanchaController;
use App\Http\Controllers\PagoController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('clientes', ClienteController::class);

Route::resource('canchas', CanchaController::class);

Route::resource('reservas', ReservaController::class);

Route::resource('tipos-canchas', TipoCanchaController::class);

Route::resource('pagos', PagoController::class);