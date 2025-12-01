<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController; // PENTING: Panggil Controllernya di sini

Route::get('/', function () {
    return redirect()->route('products.index'); // Redirect halaman utama ke list produk
});

// Jalur Ajaib (Otomatis bikin jalur Create, Read, Update, Delete)
Route::resource('products', ProductController::class);