<?php

use App\Http\Controllers\Product\IndexController;
use App\Http\Controllers\Product\ShowController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/products', IndexController::class)->name('products.index');
Route::get('/products/{product}', ShowController::class)->name('products.show');
