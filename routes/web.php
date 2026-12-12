<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\UserManagementController;

// Halaman yang hanya bisa diakses sebelum login
Route::middleware('guest')->group(function () {

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');

});

// Halaman yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Category Management
    Route::resource('categories', CategoryController::class)
        ->except(['show']);

    // Item Management
    Route::resource('items', ItemController::class)
        ->except(['show']);

    // Stock Transaction Management
    Route::get('/stock-transactions', [StockTransactionController::class, 'index'])
        ->name('stock-transactions.index');

    Route::get('/stock-transactions/create', [StockTransactionController::class, 'create'])
        ->name('stock-transactions.create');

    Route::post('/stock-transactions', [StockTransactionController::class, 'store'])
        ->name('stock-transactions.store');

    // Transaction History
    Route::get('/transaction-history', [StockTransactionController::class, 'history'])
        ->name('transaction-history.index');

    // User Management (Admin Only)
    Route::middleware('admin')->group(function () {

        Route::get('/users', [UserManagementController::class, 'index'])
            ->name('users.index');

        Route::post('/users/{user}/approve', [UserManagementController::class, 'approve'])
            ->name('users.approve');

        Route::post('/users/{user}/reject', [UserManagementController::class, 'reject'])
            ->name('users.reject');

    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});