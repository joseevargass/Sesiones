<?php

use App\Http\Controllers\AuthController;
use App\Http\Middleware\SessionToken;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware(SessionToken::class.':guest')->group(function () {
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->middleware('throttle:6,1,register');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1,login');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware(SessionToken::class.':required')
    ->name('logout');
