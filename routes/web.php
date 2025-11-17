<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserManagementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Root redirect
Route::get('/', function () {
    return redirect()->route('login');
});

// ==================== GUEST ROUTES ====================

// Login Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Register Routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Password Reset Routes
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

// ==================== AUTHENTICATED ROUTES ====================

Route::middleware('auth')->group(function () {
    // User Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// ==================== ADMIN ROUTES ====================

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Admin Dashboard (Super Admin only)
    Route::get('/dashboard', [AdminController::class, 'index'])
        ->middleware('admin')
        ->name('dashboard');

    // User Management (Super Admin only)
    Route::resource('users', UserManagementController::class)
        ->middleware('admin');

    // Reset password (Super Admin only)
    Route::post('/users/{user}/reset-password', [UserManagementController::class, 'resetPassword'])
        ->middleware('admin')
        ->name('users.reset-password');

    // Bulk actions (Super Admin only)
    Route::post('/users/bulk-update-status', [UserManagementController::class, 'bulkUpdateStatus'])
        ->middleware('admin')
        ->name('users.bulk-update-status');
});
