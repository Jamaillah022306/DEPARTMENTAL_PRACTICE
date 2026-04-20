<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RiceItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;

// ─── Public routes (guest only) ──────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/',       [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login',  [AuthController::class, 'showLogin']);
    Route::post('/login', [AuthController::class, 'login']);
});

// ─── Protected routes (must be authenticated) ────────────────────────────────
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rice Menu Management (full CRUD)
    Route::resource('rice', RiceItemController::class);

    // Order Management
    Route::get('/orders',          [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create',   [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders',         [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}',  [OrderController::class, 'show'])->name('orders.show');

    // Payment Management
    Route::get('/payments',                        [PaymentController::class, 'index'])->name('payments.index');
    Route::patch('/payments/{payment}/mark-paid',  [PaymentController::class, 'markPaid'])->name('payments.markPaid');
    Route::patch('/payments/{payment}/mark-unpaid',[PaymentController::class, 'markUnpaid'])->name('payments.markUnpaid');
});
