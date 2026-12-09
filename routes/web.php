<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// Storefront
Route::get('/', HomeController::class)->name('home');
Route::get('/san-pham', [ShopController::class, 'index'])->name('shop.index');
Route::view('/ho-tro', 'pages.help')->name('help');
Route::get('/san-pham/{product}', [ShopController::class, 'show'])->name('shop.show');

Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::post('/gio-hang', [CartController::class, 'add'])->name('cart.add');
Route::patch('/gio-hang/{variant}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/gio-hang/{variant}', [CartController::class, 'remove'])->name('cart.remove');

Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/dang-nhap', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/dang-ky', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/dang-ky', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/dang-xuat', [AuthController::class, 'logout'])->name('logout');

    Route::get('/thanh-toan', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/thanh-toan', [CheckoutController::class, 'place'])->name('checkout.place');
    Route::post('/thanh-toan/ma-giam-gia', [CheckoutController::class, 'promo'])->name('checkout.promo');

    Route::get('/tai-khoan/don-hang', [AccountController::class, 'orders'])->name('account.orders');
    Route::get('/tai-khoan/don-hang/{order}', [AccountController::class, 'show'])->name('account.orders.show');
    Route::post('/tai-khoan/don-hang/{order}/huy', [AccountController::class, 'cancel'])->name('account.orders.cancel');
    Route::post('/tai-khoan/don-hang/{order}/da-nhan', [AccountController::class, 'receive'])->name('account.orders.receive');

    Route::post('/danh-gia', [ReviewController::class, 'store'])->name('reviews.store');
});

// Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::resource('categories', Admin\CategoryController::class)->except('show');
    Route::resource('products', Admin\ProductController::class)->except(['show', 'destroy']);
    Route::post('products/{product}/toggle', [Admin\ProductController::class, 'toggle'])->name('products.toggle');
    Route::resource('promotions', Admin\PromotionController::class)->except('show');

    Route::get('orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}', [Admin\OrderController::class, 'update'])->name('orders.update');

    Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::patch('users/{user}', [Admin\UserController::class, 'update'])->name('users.update');

    Route::get('reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('reviews/{review}', [Admin\ReviewController::class, 'update'])->name('reviews.update');
});
