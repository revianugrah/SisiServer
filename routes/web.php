<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return redirect()->route('products.index');
});

// resource route untuk products
Route::resource('products', ProductController::class);

// Auth routes (opsional) — jika mau pakai scaffolding Laravel Breeze / UI
