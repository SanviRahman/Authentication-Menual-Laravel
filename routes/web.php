<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public routes
Route::get('signup', [UserController::class, 'signup'])->name('signup');
Route::get('login', [UserController::class, 'login'])->name('login');
Route::post('signup', [UserController::class, 'signupcheck'])->name('signupcheck');
Route::post('login', [UserController::class, 'logincheck'])->name('logincheck');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('dashboard', [UserController::class, 'userdashboard'])->name('dashboard');
    Route::get('logout', [UserController::class, 'logout'])->name('logout');
});