<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Admin Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('admin');
    
    // User Dashboard
    Route::get('/user-dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard')->middleware('user');
    Route::get('/user-tasks', [UserDashboardController::class, 'tasks'])->name('user.tasks')->middleware('user');

    // Staff CRUD — Admin only
    Route::get('/staff-api', [StaffController::class, 'getStaff'])->middleware('admin');
    Route::post('/staff-api', [StaffController::class, 'store'])->middleware('admin');
    Route::put('/staff-api/{staff}', [StaffController::class, 'update'])->middleware('admin');
    Route::delete('/staff-api/{staff}', [StaffController::class, 'destroy'])->middleware('admin');

    // User CRUD — Admin only
    Route::get('/users-api', [UserController::class, 'getUsers'])->middleware('admin');
    Route::post('/users-api', [UserController::class, 'store'])->middleware('admin');
    Route::put('/users-api/{user}', [UserController::class, 'update'])->middleware('admin');
    Route::delete('/users-api/{user}', [UserController::class, 'destroy'])->middleware('admin');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});