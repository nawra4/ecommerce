<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'index'])->name('landing');
Route::get('/products', [ProductController::class, 'products'])->name('products');
