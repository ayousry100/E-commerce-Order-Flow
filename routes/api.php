<?php

use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Ensure web middleware for session handling if needed, or api if stateless (using custom session ID)
// For this simple task, we use 'web' group for session persistence or pass session in request if needed.
// However, the request asks for API endpoints, let's use the 'api' prefix but ensure session works if we use it.

Route::get('/products', [ProductController::class, 'index']);
Route::post('/cart/items', [CartController::class, 'store']);
Route::get('/cart', [CartController::class, 'index']);
Route::post('/checkout', [CheckoutController::class, 'store']);
Route::post('/admin/orders/{id}/refund', [AdminOrderController::class, 'refund']);
