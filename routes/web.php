<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/koperasi', [ProductController::class, 'index'])->name('koperasi.home');

//PKK
Route::get('/pkk', [ProductController::class, 'index'])->name('pkk.home');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');






Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [OrderController::class, 'process'])->name('checkout.process');
Route::post('/checkout', [CartController::class, 'checkoutProcess'])->name('checkout');
Route::get('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');   
Route::post('/checkout/process', [CartController::class, 'checkoutProcess'])->name('checkout.process');
Route::get('/checkout/confirm/{id}', [OrderController::class, 'confirm'])->name('confirm.index');


Route::get('/success/{id}', [OrderController::class, 'success'])->name('success.index');

Route::get('/orders', [OrderController::class, 'history'])->name('order.history');

require __DIR__.'/auth.php';
