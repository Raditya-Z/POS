<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SalesController;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Product
Route::get('/products', [ProductController::class, 'index'])->name('products');
// Category
Route::prefix('category')->group(function () {
    Route::get('/food-beverage', [ProductController::class, 'foodBeverage'])
        ->name('category.food');
    Route::get('/beauty-health', [ProductController::class, 'beautyHealth'])
        ->name('category.beauty');
    Route::get('/home-care', [ProductController::class, 'homeCare'])
        ->name('category.home');
    Route::get('/baby-kid', [ProductController::class, 'babyKid'])
        ->name('category.baby');
});

// Sales
Route::get('/sales', [SalesController::class, 'index'])->name('sales');

// User
Route::get('/user/{id}/name/{name}', [UserController::class, 'profile'])
    ->name('user');