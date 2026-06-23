<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;


// Mengambil semua produk
Route::get('/products', [ProductController::class, 'index']);

// Mengambil detail satu produk
Route::get('/products/{id}', [ProductController::class, 'show']);

// Menyimpan produk baru (dapat dipanggil oleh admin/client)
Route::post('/products', [ProductController::class, 'store']);

// Mengubah data produk (dapat dipanggil oleh admin)
Route::put('/products/{id}', [ProductController::class, 'update']);

// Menghapus produk (dapat dipanggil oleh admin)
Route::delete('/products/{id}', [ProductController::class, 'destroy']);

// Mengurangi stok produk (dipanggil secara internal oleh Order Service)
Route::post('/products/{id}/reduce-stock', [ProductController::class, 'reduceStock']);
