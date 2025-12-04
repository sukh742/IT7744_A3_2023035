<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminPostController; // Import AdminPostController
use App\Http\Controllers\Admin\AdminUserController; // Import AdminUserController
use App\Http\Controllers\UserProfileController; // Import UserProfileController

// Homepage - SPA entry point
Route::get('/', function () {
    return view('app');
})->name('home');

// Authentication routes
Route::view('/register', 'auth.register')->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard - user specific
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// User Profile routes
Route::middleware(['auth'])->group(function () {
    Route::get('/profile/edit', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');
});

// Full CRUD for Posts
Route::resource('posts', PostController::class);

// View posts by specific user
Route::get('/{user}/posts', [DashboardController::class, 'userPosts'])->name('posts.user');

// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminPostController::class, 'index'])->name('dashboard');
    Route::resource('posts', AdminPostController::class);
    Route::resource('users', AdminUserController::class);
});
