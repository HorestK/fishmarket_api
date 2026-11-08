<?php

use App\Http\Controllers\Product\IndexController;
use App\Http\Controllers\Product\ShowController;
use App\Http\Controllers\User\LikeController;
use App\Http\Controllers\User\LikesController;
use App\Http\Controllers\User\LoginController;
use App\Http\Controllers\User\LogoutController;
use App\Http\Controllers\User\RegisterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/products', IndexController::class)->name('products.index');
Route::get('/products/{product}', ShowController::class)->name('products.show');

Route::post('/register', RegisterController::class)->name('user.register');
Route::post('/login', LoginController::class)->name('user.login');
Route::post('/logout', LogoutController::class)->name('user.logout')->middleware('auth:sanctum');

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::post('/users/{user}/likes/{product}', LikeController::class)->name('user.likes.store');
    Route::get('/users/{user}/likes', LikesController::class)->name('user.likes');
});
