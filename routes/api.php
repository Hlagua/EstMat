<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\LibroController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// 1. Ruta de usuario (Generada por Sanctum)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// --- 2. RUTAS PARA AUTORES ---

// Rutas de búsqueda (Deben ir ANTES del resource)
Route::get('autores/buscar/cedula/{cedula}', [AutorController::class, 'buscarPorCedula']);
Route::get('autores/buscar/nombre/{nombre}', [AutorController::class, 'buscarPorNombre']);

// Rutas estándar CRUD (index, store, show, update, destroy)
Route::apiResource('autores', AutorController::class);


// --- 3. RUTAS PARA LIBROS ---

// Rutas de búsqueda (Deben ir ANTES del resource)
Route::get('libros/buscar/titulo/{titulo}', [LibroController::class, 'buscarPorNombre']);
Route::get('libros/buscar/autor/{cedula}', [LibroController::class, 'buscarPorAutor']);

// Rutas estándar CRUD
Route::apiResource('libros', LibroController::class);