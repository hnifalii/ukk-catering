<?php

use App\Http\Controllers\admin\CategoryAdminController;
use App\Http\Controllers\admin\OrderAdminController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
    Route::post('/login', [AuthController::class, 'loginProcess'])->name('login.process');

    Route::get('/register', [AuthController::class, 'registerPage'])->name('register');
    Route::post('/register', [AuthController::class, 'registerProcess'])->name('register.process');
});

Route::middleware('auth')->group(function () {

    // User dashboard
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');

        // Orders
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', [DashboardController::class, 'orders'])->name('index');
            Route::get('/{id}', [DashboardController::class, 'showOrder'])->name('orders.show');
        });

        // Address
        Route::prefix('address')->name('address.')->group(function () {
            Route::get('/', [DashboardController::class, 'addresses'])->name('index');
            Route::get('/create', [DashboardController::class, 'createAddress'])->name('create');
            Route::post('/store', [DashboardController::class, 'storeAddress'])->name('store');
            Route::get('/{id}/edit', [DashboardController::class, 'editAddress'])->name('edit');
            Route::post('/{id}/update', [DashboardController::class, 'updateAddress'])->name('update');
            Route::get('/{id}/delete', [DashboardController::class, 'deleteAddress'])->name('delete');

            // Default address
            Route::put('/{id}/default', [DashboardController::class, 'setDefaultAddress'])->name('default');
        });
    });

    // Cart routes
    Route::prefix('cart')->name('cart.')->group(function () {
//        Route::get('/data', [CartController::class, 'getCart'])->name('data');
        Route::post('/add', [CartController::class, 'add'])->name('add');
        Route::post('/update', [CartController::class, 'update'])->name('update');
        Route::post('/remove', [CartController::class, 'remove'])->name('remove');
    });

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/payment/{order}', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Index/home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Menus page
Route::prefix('menus')->name('menus.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/search', [ProductController::class, 'search'])->name('search');
    Route::get('/{id}', [ProductController::class, 'show'])->name('show');
});


// Admin pages
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'adminIndex'])->name('dashboard');

    // Orders group
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderAdminController::class, 'index'])->name('index');
        Route::get('/{id}', [OrderAdminController::class, 'show'])->name('show');

        // Update status
        Route::put('/{id}', [OrderAdminController::class, 'update'])->name('update');
    });

    // Products group
    Route::prefix('product')->name('products.')->group(function () {
        Route::get('/', [ProductAdminController::class, 'index'])->name('index');
        Route::get('/search', [ProductAdminController::class, 'search'])->name('search');
        Route::get('/create', [ProductAdminController::class, 'create'])->name('create');
        Route::post('/', [ProductAdminController::class, 'store'])->name('store');
        Route::get('/{product}/edit', [ProductAdminController::class, 'edit'])->name('edit');
        Route::put('/{product}', [ProductAdminController::class, 'update'])->name('update');
        Route::delete('/{id}', [ProductAdminController::class, 'destroy'])->name('destroy');
    });

    // Categories group
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryAdminController::class, 'index'])->name('index');
        Route::get('/search', [CategoryAdminController::class, 'search'])->name('search');
        Route::get('/create', [CategoryAdminController::class, 'create'])->name('create');
        Route::post('', [CategoryAdminController::class, 'store'])->name('store');
        Route::get('/{category}/edit', [CategoryAdminController::class, 'edit'])->name('edit');
        Route::put('/{category}', [CategoryAdminController::class, 'update'])->name('update');
        Route::delete('/{id}', [CategoryAdminController::class, 'destroy'])->name('destroy');
    });
});

