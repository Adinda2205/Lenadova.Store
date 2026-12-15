<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreController;

Route::get('/', [StoreController::class, 'login'])->name('login');
Route::get('/login', [StoreController::class, 'login']);

Route::get('/dashboard', [StoreController::class, 'dashboard'])->name('dashboard');
Route::get('/katalog', [StoreController::class, 'catalog'])->name('catalog');

Route::get('/pemesanan', [StoreController::class, 'order'])->name('order');

Route::post('/pemesanan', [StoreController::class, 'storeOrder'])
    ->name('order.store');

Route::get('/riwayat', [StoreController::class, 'history'])->name('history');

// Centang pembayaran Lunas
Route::patch('/history/{id}/payment', [StoreController::class, 'togglePayment'])
    ->name('history.payment');

Route::delete('/history', [StoreController::class, 'clearAllOrders'])
    ->name('history.clear');

Route::delete('/history/{id}', [StoreController::class, 'destroyOrder'])
    ->name('history.destroy');
