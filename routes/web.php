<?php

use Illuminate\Support\Facades\Route;

// root will show the posts index (home = feed/posts)
// Route::get('/', function () { return view('welcome'); });

use App\Http\Controllers\Web\PostController as WebPostController;
use App\Http\Controllers\Web\ProfileController as WebProfileController;
use App\Http\Controllers\Web\AuthController as WebAuthController;
use App\Http\Controllers\Web\DashboardController as DashboardController;
use App\Http\Controllers\Web\ForgotPasswordController as ForgotPasswordController;
use App\Http\Controllers\Web\ResetPasswordController as ResetPasswordController;

Route::middleware(['web'])->group(function () {
    Route::get('/feed', [WebPostController::class, 'feed'])->name('feed');
    // Make the site root show the posts listing (home)
    Route::get('/', [WebPostController::class, 'index'])->name('home');
    // Keep resource routes for posts but remove the index to avoid conflict with '/'
    Route::resource('posts', WebPostController::class)->except(['index']);
    Route::post('posts/{post}/like', [WebPostController::class, 'toggleLike'])->name('posts.like')->middleware('auth');
    // comments
    Route::post('posts/{post}/comments', [\App\Http\Controllers\Web\CommentController::class, 'store'])->name('posts.comments.store')->middleware('auth');

    // Auth
    Route::get('register', [WebAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [WebAuthController::class, 'register']);
    Route::get('login', [WebAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [WebAuthController::class, 'login']);
    Route::post('logout', [WebAuthController::class, 'logout'])->name('logout');

    // Password reset
    Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

    // Profiles
    Route::get('profiles/{profile}', [WebProfileController::class, 'show'])->name('profiles.show');
    Route::get('profiles/{profile}/edit', [WebProfileController::class, 'edit'])->name('profiles.edit')->middleware('auth');
    Route::post('profiles/{profile}', [WebProfileController::class, 'update'])->name('profiles.update')->middleware('auth');
    Route::post('profiles/{profile}/delete', [WebProfileController::class, 'destroy'])->name('profiles.destroy')->middleware('auth');

    // Dashboard: move landing to /posts so it's accessible where the user expects
    Route::get('/posts', [DashboardController::class, 'landing']);
    Route::get('/dashboard', [DashboardController::class, 'home'])->name('dashboard')->middleware('auth');
    Route::get('/registered', [DashboardController::class, 'registered'])->name('registered');
    // Notifications
    Route::get('notifications', [\App\Http\Controllers\Web\NotificationController::class, 'index'])->name('notifications.index')->middleware('auth');
    Route::post('notifications/{id}/read', [\App\Http\Controllers\Web\NotificationController::class, 'markRead'])->name('notifications.read')->middleware('auth');
});
