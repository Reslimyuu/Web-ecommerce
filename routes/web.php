<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::resource('products', ProductController::class);

Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

Route::get('/', function () {
    return view('home');
});
