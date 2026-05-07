<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleadoController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/empleados', [EmpleadoController::class, 'index']);

Route::post('/empleados', [EmpleadoController::class, 'store']);

Route::get('/empleados/eliminar/{id}', [EmpleadoController::class, 'destroy']);

Route::get('/empleados/editar/{id}', [EmpleadoController::class, 'edit']);

Route::post('/empleados/actualizar/{id}', [EmpleadoController::class, 'update']);