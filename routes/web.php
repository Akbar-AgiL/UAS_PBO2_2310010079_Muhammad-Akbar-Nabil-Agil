<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SembakoController;
use App\Http\Controllers\KaryawanController;
use App\Models\Karyawan;
use App\Models\Sembako;

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// AUTH
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// DASHBOARD (STATISTIK)
Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalKaryawan' => Karyawan::count(),
        'totalSembako'  => Sembako::count(),
    ]);
})->middleware('auth')->name('dashboard');

// CRUD SEMBAKO
Route::resource('sembako', SembakoController::class)->middleware('auth');

// CRUD KARYAWAN
Route::resource('karyawan', KaryawanController::class)->middleware('auth');
