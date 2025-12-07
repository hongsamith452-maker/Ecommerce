<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserAuthController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Product\CategoryController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\Product\OrderProductController;
use Illuminate\Support\Facades\Auth;


// =====================
// FRONT PAGE
// =====================
Route::get('/', [ProductController::class, 'showProducts'])->name("HomePage");
// Public order placement
Route::post('/place-order', [OrderProductController::class, 'OrderProduct'])->name('order.store');


// =====================
// CUSTOMER ROUTES (must login as customer)
// =====================
Route::prefix('Customer')->middleware('customer')->group(function () {

    Route::get('/products', [ProductController::class, 'showProducts'])->name('customer.products');
    Route::get('/product/{id}', [ProductController::class, 'showProductDetail'])->name('customer.product.detail');
    Route::get('/payment_page', function () {
        return view('Customer.payment_page');
    })->name('customer.payment');
    Route::get('/index', [ProductController::class, 'showProducts'])->name('customer.index');
    Route::get('/orders/{id}', [OrderProductController::class, 'show'])->name('order.show');
});
// =====================
// ORDER ROUTES (customer only)
// =====================
Route::middleware('customer')->group(function () {

    Route::get('/orders/{id}', [OrderProductController::class, 'show'])->name('order.show');
});
// Public product detail route (no middleware)
Route::get('/Customer/product/{id}', [ProductController::class, 'showProductDetail'])->name('product.detail');
// =====================
// AUTH ROUTES
// =====================
Route::prefix('Auth')->group(function () {

    Route::get('/register', function () {
        return view('Auth.register');
    })->name('auth.register');

    Route::get('/login', function () {
        return view('Auth.login');
    })->name('auth.login');

    Route::post('/register', [UserAuthController::class, 'register'])->name('auth.register.post');

    Route::post('/login', [UserAuthController::class, 'login'])->name('auth.login.post');

    Route::post('/logout', [UserAuthController::class, 'logout'])->name('auth.logout');
});
    // Admin login
    Route::get('/admin/login', function(){
        return view('Auth.login', ['isAdmin' => true]);
    })->name('admin.login');

    Route::post('/admin/login', [AdminAuthController::class, 'login'])
        ->name('admin.login.post');
        Route::get('/logout', [UserAuthController::class, 'logout'])->name('auth.logout');
        Route::post('/logout', [UserAuthController::class, 'logout'])->name('auth.logout');
// =====================
// DASHBOARD ROUTES (ADMIN ONLY)
// =====================
Route::prefix('Dashboard')->middleware('admin')->group(function () {

    Route::get('/layoutAdmin', fn() => view('Dashboard.show_product'))->name('dashboard.home');
    Route::get('/product', fn() => view('Dashboard.product'));
    Route::get('/category', fn() => view('Dashboard.category'));
    Route::get('/product/create', [ProductController::class, 'create'])->name('dashboard.product.create');
    Route::post('/product/store', [ProductController::class, 'store'])->name('dashboard.product.store');
    Route::post('/category/store', [CategoryController::class, 'store'])->name('dashboard.category.store');
    Route::get('/show_product', [ProductController::class, 'showProductsAdmin'])->name('dashboard.products');
    // Product edit/update/delete
    Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
    Route::post('/product/{id}/update', [ProductController::class, 'update'])->name('product.update');
    Route::post('/product/{id}/delete', [ProductController::class, 'delete'])->name('product.delete');
    Route::get('/show_user', [UserAuthController::class, 'showUser'])->name('dashboard.users');
    // User edit/update/delete
    Route::get('/user/{id}/edit', [UserAuthController::class, 'edit'])->name('user.edit');
    Route::post('/user/{id}/update', [UserAuthController::class, 'update'])->name('user.update');
    Route::post('/user/{id}/delete', [UserAuthController::class, 'delete'])->name('user.delete');
    // Legacy duplicates removed
    Route::get('/dashboard/Total_Products', [ProductController::class, 'TotalProduct'])->name('dashboard.Total_Product');
    Route::get('/orders', [OrderProductController::class, 'index'])->name('orders.index');
    Route::get('/order-details', [OrderProductController::class, 'detailsIndex'])->name('order_details.index');
    Route::get('/order/{id}', [OrderProductController::class, 'showOrder'])->name('order.view');
    Route::post('/order/{id}/delete', [OrderProductController::class, 'delete'])->name('order.delete');
    Route::get('/orders', [OrderProductController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderProductController::class, 'showOrder'])->name('orders.show');
    Route::delete('/orders/{id}', [OrderProductController::class, 'deleteOrder'])->name('orders.delete');
    Route::get('/print/{orderId}', [OrderProductController::class, 'print'])->name('orders.print'); // full order
    Route::get('/item/{orderId}/{itemId}/print', [OrderProductController::class, 'printItem'])->name('orders.printItem'); // single item
});
