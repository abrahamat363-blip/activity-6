<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController; // <- AGREGA ESTA LÍNEA

Route::get('/', function () {
    return view('welcome');
});

// -------------------------------------------------------------
// RUTA RESOURCE DE PRODUCTS
// -------------------------------------------------------------
Route::resource('products', ProductController::class);
