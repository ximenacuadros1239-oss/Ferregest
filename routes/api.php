<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductoApiController;
use App\Http\Controllers\Api\CategoriaApiController;
use App\Http\Controllers\Api\ProveedorApiController;

Route::apiResource('productos', ProductoApiController::class)
    ->names('api.productos');

Route::apiResource('categorias', CategoriaApiController::class)
    ->names('api.categorias');

Route::apiResource('proveedores', ProveedorApiController::class)
    ->names('api.proveedores');