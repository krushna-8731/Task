<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [UserController::class, 'userlisting'])->name('user.userlisting');
Route::post('/user-create', [UserController::class, 'create'])->name('user.create');
Route::post('/user-update', [UserController::class, 'update'])->name('user.update');
Route::post('/user-delete', [UserController::class, 'delete'])->name('user.delete');

Route::get('login', [LoginController::class, 'login'])->name('user.login');
Route::post('login/check', [LoginController::class, 'check'])->name('user.check');
Route::get('dashboard', [LoginController::class, 'dashboard'])->name('user.dashboard');



