<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;

Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::post('/pinjam', [FrontController::class, 'storePinjam'])->name('front.pinjam');
Route::get('/search-customer', [FrontController::class, 'searchCustomer'])->name('front.searchCustomer');

// cetak pdf
Route::get('/admin/pinjaman/{pinjaman}/pdf', [\App\Http\Controllers\PinjamanController::class, 'cetakPDF'])->name('pinjaman.pdf');
