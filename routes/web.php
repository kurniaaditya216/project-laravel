<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Ketika user membuka alamat: http://nama-project.test/products
// Laravel akan memanggil method index() di dalam ProductController
Route::get('/products', [ProductController::class, 'index']);