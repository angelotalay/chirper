<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChirpController;

Route::get('/', [ChirpController::class, 'index']);
Route::middleware('auth')->group(function(){
    Route::post('/chirps', [ChirpController::class, 'store']);
    Route::get('/chirps/{chirp}/edit', [ChirpController::class, 'edit']);
    Route::put('/chirps/{chirp}', [ChirpController::class, 'update']);
    Route::delete('/chirps/{chirp}', [ChirpController::class, 'destroy']);
});

// Register routes
Route::view('/register', 'auth.register')->middleware('guest')->name('register'); //named route 
Route::post("/register", RegisterController::class)->middleware('guest'); 

// Logout routes 
Route::post('/logout', LogoutController::class)->middleware('auth');

// Login routes 
Route::view('/login', 'auth.login')->middleware('guest');
Route::post('/login', LoginController::class)->middleware('guest')->name('login');