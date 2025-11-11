<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MealTimeController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\StudentController;
use Illuminate\Support\Facades\Route;

// ── GUEST: Login + Password Reset (only if not admin) ───────────────
Route::middleware('admin.guest')->group(function () {

    // Login
    Route::get('login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('login', [AuthController::class, 'login'])
        ->name('login.post');

    // ── Forgot Password ─────────────────────────────────────────────
    Route::get('password/forgot', [ForgotPasswordController::class, 'showLinkRequestForm'])
        ->name('password.request');                    // → /admin/password/forgot

    Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])
        ->name('password.email');                      // → POST /admin/password/email

    // ── Reset Password (with token) ─────────────────────────────────
    Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])
        ->name('password.reset');                      // → /admin/password/reset/{token}

    Route::post('password/reset', [ResetPasswordController::class, 'reset'])
        ->name('password.update');                     // → POST /admin/password/reset
});

// ── LOGOUT (admin only) ───────────────────────────────────────────
Route::post('logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('admin.auth');

// ── PROTECTED: Admin panel ────────────────────────────────────────
Route::middleware('admin.auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('manage-menu', MenuController::class);
    Route::resource('manage-orders', OrderController::class);
    Route::resource('manage-students', StudentController::class);
    Route::resource('manage-meal-time', MealTimeController::class);
});