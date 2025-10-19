<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\ProductoController;

//Rutas de categorias
Route::post('/guardar-categoria', [CategoriaController::class, 'store']);
Route::get('/todas-las-categorias', [CategoriaController::class, 'index']);
Route::get('/categorias/{categoria}', [CategoriaController::class, 'show']);
Route::put('/actualizar-categoria/{categoria}',[CategoriaController::class, 'update']);
Route::delete('/eliminar-categoria/{categoria}',[CategoriaController::class, 'destroy']);

//Rutas de producto
Route::get('/consultar-todos-producto',[ProductoController::class, 'index']);
Route::get('/consultar-producto/{producto}',[ProductoController::class, 'show']);
Route::post('/guardar-producto',[ProductoController::class, 'store']);
Route::put('/actualizar-producto/{producto}',[ProductoController::class, 'update']);
Route::delete('/eliminar-producto/{producto}',[ProductoController::class, 'destroy']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});