<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\CargoController;

Route::get('/', function () {
    return view('welcome');
});
//~~~~~RUTAS PARA AREAS~~~~~~~~~~~
// RUTA 1: Muestra el formulario para crear un área
Route::get('/areas/crear', [AreaController::class, 'create'])->name('areas.create');
// RUTA 2: Recibe los datos del formulario y los guarda
Route::post('/areas', [AreaController::class, 'store'])->name('areas.store');
//~~~~~~RUTAS PARA CARGOS~~~~~~~~~
// RUTA 1: Muestra el formulario para crear un cargo
Route::get('/cargos/crear', [CargoController::class, 'create'])->name('cargos.create');

// RUTA 2: Recibe los datos del formulario y los guarda
Route::post('/cargos', [CargoController::class, 'store'])->name('cargos.store');