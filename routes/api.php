<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\User\UserAuthController;
use App\Http\Controllers\User\UserDashboardController;

// ADMIN AUTH
Route::prefix('admin')->group(function(){
    Route::post('/register', [AdminAuthController::class, 'register']);
    Route::post('/login', [AdminAuthController::class, 'login']);

    Route::middleware(['auth:sanctum', 'role:admin'])->group(function(){
        Route::get('page', [AdminPageController::class, 'index']);
    });
});

//  USER AUTH
Route::prefix('user')->group(function(){
    Route::post('/register', [UserAuthController::class, 'register']);
    Route::post('/login', [UserAuthController::class, 'login']);

    Route::middleware(['auth:sanctum', 'role:customer'])->group(function(){
        Route::get('/page', [UserPageController::class, 'index']);
    });
});
