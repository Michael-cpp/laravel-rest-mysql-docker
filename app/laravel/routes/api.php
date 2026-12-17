<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoodsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Credentials travel in the request body, never in the URL, so they don't end up in logs.
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', fn (Request $request) => $request->user());

    Route::get('/goods', [GoodsController::class, 'index']);
    Route::get('/goods/{goods}', [GoodsController::class, 'show'])->whereNumber('goods');
});
