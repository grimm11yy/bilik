<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenyewaController;
use Illuminate\Support\Facades\Route;

// Halaman publik: daftar kamar yang masih tersedia
Route::get('/', [BerandaController::class, 'index'])->name('beranda');

// Hanya untuk pengguna yang belum login
Route::middleware('guest:pemilik,penyewa')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Bisa diakses pemilik maupun penyewa yang sudah login
Route::middleware('auth:pemilik,penyewa')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::view('/dashboard', 'dashboard')->name('dashboard');
});

// Khusus pemilik
Route::middleware('auth:pemilik')->group(function () {
    Route::resource('kamar', KamarController::class);
    Route::resource('fasilitas', FasilitasController::class)
        ->except('show')->parameters(['fasilitas' => 'fasilitas']);
    Route::resource('penyewa', PenyewaController::class)->parameters(['penyewa' => 'penyewa']);
});
