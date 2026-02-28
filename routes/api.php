<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PerfumeController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\PaymentMethodController;
use App\Http\Controllers\Api\PurchaseController;

/*
|--------------------------------------------------------------------------
| 1. Authentication Routes
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->name('login');


/*
|--------------------------------------------------------------------------
| 2. Public Routes (لا تحتاج توكين)
|--------------------------------------------------------------------------
*/

// Perfumes
Route::get('/perfumes', [PerfumeController::class, 'index']);
Route::get('/perfumes/{id}', [PerfumeController::class, 'show']);
Route::get('/perfumes/search/{keyword}', [PerfumeController::class, 'search']);

// Categories
Route::get('/categories', [CategoryController::class, 'index']);


/*
|--------------------------------------------------------------------------
| 3. Authenticated Users Routes (لازم تسجيل دخول)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // Cart
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'store']);
    Route::put('/cart/{id}', [CartController::class, 'update']);
    Route::delete('/cart/{id}', [CartController::class, 'destroy']);

    // Orders
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::put('/orders/{id}/cancel', [OrderController::class, 'cancel']);

    // Contact (لليوزر العادي)
    Route::post('/contact', [ContactController::class, 'store']);
    Route::get('/my-contacts', [ContactController::class, 'myMessages']);

    /*
    |--------------------------------------------------------------------------
    | Payment Routes (لأي يوزر مسجل دخول)
    |--------------------------------------------------------------------------
    */
    Route::prefix('payment')->group(function () {
        Route::get('/methods', [PaymentMethodController::class, 'index']);
        Route::post('/purchase', [PurchaseController::class, 'store']);
    });


    /*
    |--------------------------------------------------------------------------
    | 4. Admin Only Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('is_admin')->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index']);

        // Manage Orders
        Route::put('/orders/{id}', [OrderController::class, 'update']);

        // Manage Perfumes
        Route::post('/perfumes', [PerfumeController::class, 'store']);
        Route::put('/perfumes/{id}', [PerfumeController::class, 'update']);
        Route::delete('/perfumes/{id}', [PerfumeController::class, 'destroy']);

        // Manage Categories
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{id}', [CategoryController::class, 'update']);
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

        // Manage Payment Methods
        Route::post('/payment/methods', [PaymentMethodController::class, 'store']);
        Route::delete('/payment/methods/{id}', [PaymentMethodController::class, 'destroy']);
    });

});
