<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\Public\HomeController::class, 'index'])->name('home');

Route::get('/katalog', [App\Http\Controllers\Public\CatalogController::class, 'index'])->name('catalog');
Route::get('/katalog/{product}', [App\Http\Controllers\Public\CatalogController::class, 'show'])->name('catalog.product');

Route::get('/produk/{product:slug}', [App\Http\Controllers\Public\ProductController::class, 'show'])->name('product.detail');

Route::get('/tentang-kami', [App\Http\Controllers\Public\PageController::class, 'about'])->name('about');
Route::get('/hubungi-kami', [App\Http\Controllers\Public\PageController::class, 'contact'])->name('contact');
