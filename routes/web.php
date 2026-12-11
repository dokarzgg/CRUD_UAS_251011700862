<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

// Halaman Frontend Publik (tanpa login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [HomeController::class, 'produk'])->name('home.produk');
Route::get('/produk-publik/{produk}', [HomeController::class, 'show'])->name('home.show');
Route::get('/gambar-produk/{produk}', [HomeController::class, 'gambar'])->name('produk.gambar');

// Autentikasi Admin (khusus tamu / belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// Panel Admin (wajib login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [ProdukController::class, 'dashboard'])->name('dashboard');

    // Export PDF harus didaftarkan sebelum resource agar tidak bentrok dengan produk.show
    Route::get('/admin/produk/export-pdf', [ProdukController::class, 'exportPdf'])->name('produk.pdf');
    Route::resource('/admin/produk', ProdukController::class)->names('produk');
});
