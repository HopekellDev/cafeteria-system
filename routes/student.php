<?php

use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
Route::get('meal-times/{mealType}', [StudentController::class, 'getMealTime'])->name('meal-times');

Route::get('orders',[OrderController::class, 'index'])->name('orders');
Route::post('orders/create', [OrderController::class, 'store'])->name('order.store');
Route::get('orders/next-day',[OrderController::class, 'nextDayOrder'])->name('order.next-day-order');

Route::get('food-menu',[StudentController::class, 'foodMenu'])->name('food.menu');

Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');