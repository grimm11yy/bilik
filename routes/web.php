<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PenyewaanController;
use App\Http\Controllers\PenyewaController;
use App\Http\Controllers\ProfilController;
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
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/penyewaan', [PenyewaanController::class, 'index'])->name('penyewaan.index');
    Route::get('/penyewaan/{penyewaan}', [PenyewaanController::class, 'show'])
        ->whereNumber('penyewaan')->name('penyewaan.show');
    Route::delete('/penyewaan/{penyewaan}', [PenyewaanController::class, 'destroy'])->name('penyewaan.destroy');
});

// Khusus pemilik
Route::middleware('auth:pemilik')->group(function () {
    Route::resource('kamar', KamarController::class);
    Route::resource('fasilitas', FasilitasController::class)
        ->except('show')->parameters(['fasilitas' => 'fasilitas']);
    Route::resource('penyewa', PenyewaController::class)->parameters(['penyewa' => 'penyewa']);
    Route::resource('pembayaran', PembayaranController::class)->except('show');

    Route::patch('/penyewaan/{penyewaan}/konfirmasi', [PenyewaanController::class, 'konfirmasi'])->name('penyewaan.konfirmasi');
    Route::patch('/penyewaan/{penyewaan}/tolak', [PenyewaanController::class, 'tolak'])->name('penyewaan.tolak');
    Route::patch('/penyewaan/{penyewaan}/selesai', [PenyewaanController::class, 'selesai'])->name('penyewaan.selesai');
});

// Khusus penyewa
Route::middleware('auth:penyewa')->group(function () {
    Route::get('/penyewaan/ajukan', [PenyewaanController::class, 'create'])->name('penyewaan.create');
    Route::post('/penyewaan', [PenyewaanController::class, 'store'])->name('penyewaan.store');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});
