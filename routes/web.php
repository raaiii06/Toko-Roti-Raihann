<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('products', ProductController::class)
        ->except(['index', 'show']);

    Route::resource('categories', CategoryController::class)
        ->except(['show']);
});

Route::resource('products', ProductController::class)
    ->only(['index', 'show']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::post('/cart/add/{product}', [CartController::class, 'add'])
    ->middleware('auth')
    ->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])
    ->middleware('auth')
    ->name('cart.index');
Route::post('/cart/checkout', [CartController::class, 'checkout'])
    ->middleware('auth')
    ->name('cart.checkout');

Route::get('/orders', [OrderController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('orders.index');

Route::get('/profile', [ProfileController::class, 'edit'])
    ->middleware('auth')
    ->name('profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])
    ->middleware('auth')
    ->name('profile.update');