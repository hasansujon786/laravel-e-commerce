<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Guest-only routes (redirects authenticated users away)
Route::middleware('guest')->group(function (): void {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    // Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
    //
    // Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    // Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Authenticated routes
Route::middleware('auth')->group(function (): void {
    // // Email verification flow
    // Route::get('/email/verify', [AuthController::class, 'showVerifyEmailNotice']) ->name('verification.notice');
    //
    // Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail']) ->middleware(['signed', 'throttle:6,1'])
    //     ->name('verification.verify');
    //
    // Route::post('/email/verification-notification', [AuthController::class, 'resendVerification'])
    //     ->middleware('throttle:6,1')
    //     ->name('verification.send');
    //
    // // Password change & logout
    // Route::get('/change-password', [AuthController::class, 'showChangePassword'])->name('password.change');
    // Route::post('/change-password', [AuthController::class, 'changePassword'])->name('password.change.update');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware('auth')->group(function (): void {
    // Protected dashboard (add 'verified' middleware if email verification is required)
    Route::view('/', 'welcome')->name('dashboard');

    Route::resource('categories', CategoryController::class);

    Route::resource('brands', BrandController::class)->only([
        'index',
        'create',
        'store',
        'edit',
        'update',
        'destroy',
    ]);

    Route::resource('products', ProductController::class);
});

// Route::controller(ProductController::class)->group(function () {
//     Route::get('products', 'index');
//     Route::get('products/add', 'add');
//     Route::get('products/pub', 'published');
//     Route::get('products/{id}', 'show');
//     /* Route::get('brand/{id}/edit', 'update'); */
//     /* Route::get('brand/{id}/del', 'delete'); */
//     /* Route::get('brand/store', 'store'); */
//     /* Route::get('brand/all', 'getAll'); */
// });
