<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\Public\HomeController::class, 'index'])->name('home');

require __DIR__.'/public.php';
require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/seller.php';
require __DIR__.'/manager.php';
require __DIR__.'/production.php';

Route::get('/notifications/unread', function () {
    return response()->json([
        'count' => auth()->check()
            ? \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count()
            : 0,
    ]);
})->middleware('auth')->name('notifications.unread');