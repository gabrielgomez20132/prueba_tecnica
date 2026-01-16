<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;


Route::get('/products', [ProductController::class, 'index']);
Route::post('/products', [ProductController::class, 'store']); // Crear
Route::get('/products/{id}', [ProductController::class, 'show']);   // Ver uno
Route::put('/products/{id}', [ProductController::class, 'update']); // Actualizar
Route::delete('/products/{id}', [ProductController::class, 'destroy']); // Eliminar


Route::get('/products/{id}/prices', [ProductController::class, 'getPrices']); // Ver precios extra
Route::post('/products/{id}/prices', [ProductController::class, 'storePrice']); // Agregar precio extra