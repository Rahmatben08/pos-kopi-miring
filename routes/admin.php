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

// ─────────────────────────────────────────────────────────────────────────────
// SHARED: Super Admin + Admin Operasional
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:super_admin,admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');

    // Keuangan — kedua role bisa akses
    Route::get('sales', [AdminSaleController::class, 'index'])->name('sales.index');
    Route::get('sales/{sale}/verify', [AdminSaleController::class, 'verify'])->name('sales.verify');
    Route::post('sales/{sale}/verify', [AdminSaleController::class, 'approve'])->name('sales.approve');

    Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/export', [AdminPaymentController::class, 'export'])->name('payments.export');
    Route::post('payments/{payment}/approve', [AdminPaymentController::class, 'approve'])->name('payments.approve');

    Route::get('reports/financial', [ReportController::class, 'financial'])->name('reports.financial');
    Route::get('reports/profit-loss', [ReportController::class, 'profitLoss'])->name('reports.profit-loss');

    // Stok & Distribusi — kedua role bisa akses
    Route::get('stock', [AdminStockController::class, 'index'])->name('stock.index');
    Route::post('stock/allocate', [AdminStockController::class, 'allocate'])->name('stock.allocate');

    Route::get('orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}/approve', [OrderController::class, 'approve'])->name('orders.approve');

    // Retur & Penggantian — kedua role bisa akses
    Route::get('returns', [AdminReturnController::class, 'index'])->name('returns.index');
    Route::get('returns/{returnModel}', [AdminReturnController::class, 'show'])->name('returns.show');
    Route::post('returns/{returnModel}/approve', [AdminReturnController::class, 'approve'])->name('returns.approve');
    Route::post('returns/{returnModel}/reject', [AdminReturnController::class, 'reject'])->name('returns.reject');

    Route::get('production/batch', [ProductionController::class, 'batch'])->name('production.batch');
    Route::post('production/batch', [ProductionController::class, 'store'])->name('production.store');
    Route::get('production/replacement', [ProductionController::class, 'replacement'])->name('production.replacement');

    // Pendaftaran Seller — kedua role bisa lihat & approve
    Route::get('sellers/pending', [AdminSellerController::class, 'pending'])->name('sellers.pending');
    Route::post('sellers/{seller}/approve', [AdminSellerController::class, 'approve'])->name('sellers.approve');
    Route::post('sellers/{seller}/reject', [AdminSellerController::class, 'reject'])->name('sellers.reject');
});

// ─────────────────────────────────────────────────────────────────────────────
// RESTRICTED: Super Admin ONLY
// Master Data (Produk, User), Audit Log
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () {

    // Master Data — hanya Super Admin
    Route::resource('products', ProductController::class);
    Route::get('products-modal-create', [ProductController::class, 'modalCreate'])->name('products.modal-create');
    Route::post('products-quick', [ProductController::class, 'quickStore'])->name('products.quick-store');

    Route::resource('users', UserController::class)->except(['edit', 'update']);

    // Sistem — hanya Super Admin
    Route::get('audit-log', [AuditLogController::class, 'index'])->name('audit-log.index');
});
