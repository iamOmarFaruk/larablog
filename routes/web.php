<?php

use App\Http\Controllers\AuthController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/categories', [\App\Http\Controllers\HomeController::class, 'categoriesEncoded'])->name('categories.index');
Route::get('/category/{category:slug}', [\App\Http\Controllers\HomeController::class, 'category'])->name('categories.show');
Route::get('/blog/{post:slug}', [\App\Http\Controllers\HomeController::class, 'show'])->name('posts.show');

// Interaction Routes (Auth Required)
Route::middleware('auth')->group(function () {
    Route::post('/posts/{post}/comments', [\App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');
    Route::post('/posts/{post}/toggle-like', [\App\Http\Controllers\LikeController::class, 'toggle'])->name('likes.toggle');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('posts', \App\Http\Controllers\Admin\PostController::class);
});
