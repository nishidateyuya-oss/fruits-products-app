<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/detail/{product}', [ProductController::class, 'show'])->name('products.show');
Route::put('/products/{product}/update', [ProductController::class, 'update'])->name('products.update');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products/register', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
Route::delete('/products/{product}/delete', [ProductController::class, 'destroy'])->name('products.destroy');
