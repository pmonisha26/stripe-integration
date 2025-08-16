<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PaymentController;

Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::post('/payment/{product}', [PaymentController::class, 'process'])->name('payment.process');
Route::get('/payment/{product}/success', [PaymentController::class, 'success'])->name('payment.success');
