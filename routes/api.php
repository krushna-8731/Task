<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;

Route::get('/listing', [UserController::class, 'listing']);
Route::post('/store', [UserController::class, 'store']);
Route::get('/edit/{id}', [UserController::class, 'edit']);

Route::put('/update/{id}', [UserController::class, 'update']);
Route::post('/delete/{id}', [UserController::class, 'destroy']);


