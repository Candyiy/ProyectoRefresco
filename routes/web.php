<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\OfertaController;
use App\Http\Controllers\PreventaController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/preventas', PreventaController::class);

Route::resource('/productos', ProductoController::class);

Route::resource('/ofertas', OfertaController::class);

Route::resource('/clientes', ClienteController::class);