<?php

use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\SaleController;
use App\Http\Controllers\Seller\StockController;
use App\Http\Controllers\Seller\ReturnController;
use App\Http\Controllers\Seller\PaymentController;
use App\Http\Controllers\Seller\ProfileController;
use App\Http\Controllers\Seller\EvaluationController;
use App\Http\Controllers\Seller\ProductionController as SellerProductionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');

    Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/sales/history', [SaleController::class, 'history'])->name('sales.history');
    Route::get('/sales/success', [SaleController::class, 'success'])->name('sales.success');
    Route::get('/sales/{sale}/print', [SaleController::class, 'printReceipt'])->name('sales.print');

    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');

    Route::get('/returns/create', [ReturnController::class, 'create'])->name('returns.create');
    Route::post('/returns', [ReturnController::class, 'store'])->name('returns.store');
    Route::get('/returns/status', [ReturnController::class, 'status'])->name('returns.status');

    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
    Route::post('/payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/evaluation', [EvaluationController::class, 'index'])->name('evaluation');

    Route::get('/production/receive', [SellerProductionController::class, 'receive'])->name('production.receive');
    Route::post('/production/receive', [SellerProductionController::class, 'store'])->name('production.receive.store');
});
