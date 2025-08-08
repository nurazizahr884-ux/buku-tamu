<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\BukuTamuController;

Route::resource('Users', UsersController::class);
Route::post('/login', [UsersController::class, 'login']);
Route::post('/logout', [UsersController::class, 'logout'])->middleware('auth:sanctum');
Route::resource('BukuTamu', BukuTamuController::class);
Route::get('/bukutamu/statistik', [BukuTamuController::class, 'statistik']);
Route::put('/BukuTamu/{id}', [BukuTamuController::class, 'update']);
Route::get('/me', [UsersController::class, 'me'])->middleware('auth:sanctum');
