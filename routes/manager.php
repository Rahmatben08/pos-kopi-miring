<?php

use App\Http\Controllers\Manager\DashboardController as ManagerDashboardController;
use App\Http\Controllers\Manager\LiveTrackingController;
use App\Http\Controllers\Manager\ReportController;
use App\Http\Controllers\Manager\AuditLogController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/live-tracking', [LiveTrackingController::class, 'index'])->name('live-tracking');
    
    Route::get('/reports/financial', [ReportController::class, 'financial'])->name('reports.financial');
    Route::get('/reports/sellers', [ReportController::class, 'sellers'])->name('reports.sellers');
    Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit-log');
});
