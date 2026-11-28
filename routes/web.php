<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'index']);
Route::get('/produk/{id}/edit', [ProductController::class, 'edit']);
Route::put('/produk/{id}/ubah', [ProductController::class, 'update']);
Route::delete('/produk/{id}', [ProductController::class, 'destroy']);
Route::get('/produk/tambah', [ProductController::class, 'create']);
Route::post('/produk/simpan', [ProductController::class, 'store']);