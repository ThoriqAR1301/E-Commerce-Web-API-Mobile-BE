<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return redirect('/login'); });

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::resource('products', ProductController::class);

    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::post('/orders/{transaction}/status', [AdminController::class, 'updateStatus'])->name('orders.status');
});

Route::middleware(['auth', 'role:pembeli'])->name('buyer.')->group(function () {
    Route::get('/home', [BuyerController::class, 'home'])->name('home');
    Route::get('/product/{product}', [BuyerController::class, 'detail'])->name('product.detail');
    Route::get('/checkout/{product}', [BuyerController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/{product}', [BuyerController::class, 'processCheckout'])->name('checkout.process');
    Route::get('/history', [BuyerController::class, 'history'])->name('history');
    Route::get('/profile', [BuyerController::class, 'profile'])->name('profile');
    Route::put('/profile', [BuyerController::class, 'updateProfile'])->name('profile.update');
});

require __DIR__.'/auth.php';