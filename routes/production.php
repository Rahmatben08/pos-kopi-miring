<?php

use App\Http\Controllers\Production\ProductionDashboardController;
use App\Http\Controllers\Production\BatchController;
use App\Http\Controllers\Production\ReplacementController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:produksi'])->prefix('production')->name('production.')->group(function () {
    Route::get('/dashboard', [ProductionDashboardController::class, 'index'])->name('dashboard');
    Route::get('/batch', [BatchController::class, 'index'])->name('batch');
    Route::get('/batch/create', [BatchController::class, 'create'])->name('batch.create');
    Route::post('/batch', [BatchController::class, 'store'])->name('batch.store');
    Route::post('/batch/{batch}/complete', [BatchController::class, 'complete'])->name('batch.complete');
    Route::get('/replacement', [ReplacementController::class, 'index'])->name('replacement');
});
