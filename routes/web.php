<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\AuthController;

// route auth customer
// JIKA SUDAH LOGIN MAKA TIDAK BISA AKSES LOGIN DAN REGISTER
Route::middleware('guest:customer')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// route logout customer
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// route frontend
// JIKA BELUM LOGIN MAKA TIDAK BISA AKSES HALAMAN UTAMA DAN PINJAM
Route::middleware('auth:customer')->group(function () {
    Route::get('/', [FrontController::class, 'index'])->name('front.index');
    Route::post('/pinjam', [FrontController::class, 'storePinjam'])->name('front.pinjam');
});

// cetak pdf admin filament
Route::get('/admin/pinjaman/{pinjaman}/pdf', [\App\Http\Controllers\PinjamanController::class, 'cetakPDF'])->name('pinjaman.pdf');
