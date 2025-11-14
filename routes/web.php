<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

Route::get('/', [ProductController::class, 'home'])->name('home');
Route::resource('products', ProductController::class);
Route::resource('categories', CategoryController::class)->only(['index','create','store']);
