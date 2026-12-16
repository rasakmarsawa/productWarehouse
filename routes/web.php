<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('items', ItemController::class);

    // Placeholder routes untuk transaksi (akan diimplementasi lengkap di Fase 4)
    Route::get('/transactions/in', function () {
        return view('transactions.placeholder', ['type' => 'masuk']);
    })->name('transactions.in');
    Route::get('/transactions/out', function () {
        return view('transactions.placeholder', ['type' => 'keluar']);
    })->name('transactions.out');
    Route::get('/transactions/correction', function () {
        return view('transactions.placeholder', ['type' => 'koreksi']);
    })->name('transactions.correction');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
