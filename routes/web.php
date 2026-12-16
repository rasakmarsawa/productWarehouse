<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('items', ItemController::class);

    // Transaksi stok (Fase 4)
    Route::get('/transactions/in', [StockTransactionController::class, 'createIn'])->name('transactions.in');
    Route::post('/transactions/in', [StockTransactionController::class, 'storeIn'])->name('transactions.in.store');
    Route::get('/transactions/out', [StockTransactionController::class, 'createOut'])->name('transactions.out');
    Route::post('/transactions/out', [StockTransactionController::class, 'storeOut'])->name('transactions.out.store');
    Route::get('/transactions/correction', [StockTransactionController::class, 'createCorrection'])->name('transactions.correction');
    Route::post('/transactions/correction', [StockTransactionController::class, 'storeCorrection'])->name('transactions.correction.store');

    // Laporan (Fase 5)
    Route::get('/reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');
    Route::get('/reports/monthly/export', [ReportController::class, 'export'])->name('reports.monthly.export');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
