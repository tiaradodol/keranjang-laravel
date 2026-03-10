<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return redirect('/login');
});

/* =======================
   AUTH
======================= */
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/* =======================
   PROTECTED ROUTES
======================= */
Route::middleware(['auth'])->group(function () {

    /* ===== ADMIN ===== */
    Route::prefix('admin')->name('admin.')->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // Sales Report
        Route::get('/report/sales', [AdminController::class, 'salesReport'])
            ->name('sales');

        // Orders
        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{id}', [AdminOrderController::class, 'show'])
            ->name('orders.show');

        Route::patch('/orders/{id}', [AdminOrderController::class, 'update'])
            ->name('orders.update');
    });


    /* ===== CUSTOMER ===== */
    Route::prefix('customer')->name('customer.')->group(function () {

        Route::get('/dashboard', [CustomerController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/products', [CustomerController::class, 'dashboard'])
            ->name('products');
    });


    /* ===== PRODUCTS (ADMIN CRUD) ===== */
    Route::resource('/products', ProductController::class);
});

Route::get('/cart', [CartController::class, 'index'])->name('customer.cart');
Route::post('/cart/add/{productId}', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/update/{cartId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{cartId}', [CartController::class, 'remove'])-> name('cart.remove');



Route::get('/checkout', [OrderController::class, 'checkout'])->name('customer.checkout');
Route::post('/checkout', [OrderController::class, 'processCheckout'])->name('customer.checkout.process');
Route::get('/orders/confirmation/{order_id}', [OrderController::class, 'confirmation'])->name('customer.orders.confirmation');
Route::get('/orders', [OrderController::class, 'orders'])->name('customer.orders');
Route::get('/orders/{orderId}', [OrderController::class, 'orderDetail'])->name('customer.orders.show');
