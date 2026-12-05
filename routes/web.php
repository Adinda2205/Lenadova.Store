<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreController;

// 1. Halaman Utama (http://127.0.0.1:8000) dan /login mengarah ke Halaman Login
Route::get('/', [StoreController::class, 'login'])->name('login');
Route::get('/login', [StoreController::class, 'login']);

// 2. Halaman-halaman aplikasi setelah klik "Masuk"
Route::get('/dashboard', [StoreController::class, 'dashboard'])->name('dashboard');
Route::get('/katalog', [StoreController::class, 'catalog'])->name('catalog');
Route::get('/pemesanan', [StoreController::class, 'order'])->name('order');
Route::get('/riwayat', [StoreController::class, 'history'])->name('history');
Route::delete('/history/{id}', [StoreController::class, 'destroyOrder'])->name('history.destroy');