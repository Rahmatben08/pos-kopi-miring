<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SaleController as AdminSaleController;
use App\Http\Controllers\Admin\ReturnController as AdminReturnController;
use App\Http\Controllers\Admin\StockController as AdminStockController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductionController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SellerController as AdminSellerController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:super_admin,admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', ProductController::class);
    Route::get('products-modal-create', [ProductController::class, 'modalCreate'])->name('products.modal-create');
    Route::post('products-quick', [ProductController::class, 'quickStore'])->name('products.quick-store');

    Route::resource('users', UserController::class)->only(['index', 'show', 'destroy']);

    Route::get('sales', [AdminSaleController::class, 'index'])->name('sales.index');
    Route::get('sales/{sale}/verify', [AdminSaleController::class, 'verify'])->name('sales.verify');
    Route::post('sales/{sale}/verify', [AdminSaleController::class, 'approve'])->name('sales.approve');

    Route::get('returns', [AdminReturnController::class, 'index'])->name('returns.index');
    Route::get('returns/{returnModel}', [AdminReturnController::class, 'show'])->name('returns.show');
    Route::post('returns/{returnModel}/approve', [AdminReturnController::class, 'approve'])->name('returns.approve');
    Route::post('returns/{returnModel}/reject', [AdminReturnController::class, 'reject'])->name('returns.reject');

    Route::get('stock', [AdminStockController::class, 'index'])->name('stock.index');

    Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');

    Route::get('orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    Route::get('production/batch', [ProductionController::class, 'batch'])->name('production.batch');
    Route::post('production/batch', [ProductionController::class, 'store'])->name('production.store');
    Route::get('production/replacement', [ProductionController::class, 'replacement'])->name('production.replacement');

    Route::get('reports/financial', [ReportController::class, 'financial'])->name('reports.financial');
    Route::get('reports/profit-loss', [ReportController::class, 'profitLoss'])->name('reports.profit-loss');

    Route::get('sellers/pending', [AdminSellerController::class, 'pending'])->name('sellers.pending');
    Route::post('sellers/{seller}/approve', [AdminSellerController::class, 'approve'])->name('sellers.approve');
    Route::post('sellers/{seller}/reject', [AdminSellerController::class, 'reject'])->name('sellers.reject');

    Route::get('audit-log', [AuditLogController::class, 'index'])->name('audit-log.index');

    Route::get('notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
});
