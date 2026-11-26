<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// BERANDA
Route::view('/', 'home')->name('home');

// DAFTAR COURSE
// Sesuaikan dengan route course yang sudah ada di project Anda.
Route::view('/courses', 'courses.index')->name('courses.index');

// LOGIN DAN FORGOT PASSWORD
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});

// HALAMAN SETELAH LOGIN
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/profile', [AuthController::class, 'profile'])
        ->name('profile');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
