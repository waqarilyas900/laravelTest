<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;

Route::get('/dashboard', function () {
    return view('dashboard');
});
Route::get('/products', [ProductController::class, 'Index'])->name('products.index');
Route::post('/products', [ProductController::class, 'Store'])->name('products.store');

Route::get('/customers', [CustomerController::class, 'Index'])->name('customers.index');
Route::post('/customers', [CustomerController::class, 'Store'])->name('customers.store');

Route::get('/orders', [OrderController::class, 'Index'])->name('orders.index');
Route::post('/orders', [OrderController::class, 'Store'])->name('orders.store');