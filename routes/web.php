<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\LogicController;
use App\Http\Controllers\AuthController;

// 1. Route untuk Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// 2. Route yang dilindungi (Harus Login dulu)
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::redirect('/', '/transactions'); // Redirect root ke transaksi

    // Fitur Rekap
    Route::get('transactions/recap', [TransactionController::class, 'recap'])->name('transactions.recap');

    // CRUD Transaksi
    Route::resource('transactions', TransactionController::class);

    // Tes Logika
    Route::get('/fibonacci', [LogicController::class, 'index'])->name('logic.fibonacci');
    Route::post('/fibonacci', [LogicController::class, 'calculate'])->name('logic.fibonacci.calculate');
});
