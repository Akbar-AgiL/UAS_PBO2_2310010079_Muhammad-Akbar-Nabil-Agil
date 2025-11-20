<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SembakoController;

// Arahkan "/" langsung ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// AUTH (Login & Register)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard — hanya untuk user login
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// CRUD DATA SEMBAKO — wajib login
Route::resource('sembako', SembakoController::class)->middleware('auth');

//logout
Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth');
