<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ChatbotController;

// GUEST ROUTES (tanpa login)
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    // Forgot Password
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
});

// AUTH ROUTES (hanya user login)
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Home (redirect otomatis ke courses)
    Route::redirect('/', '/courses')->name('home');

    // Profile
    Route::view('/profile', 'profile')->name('profile');

    // COURSES
    Route::prefix('courses')->group(function () {
        Route::get('/', [CourseController::class, 'index'])->name('courses.index');
        Route::get('/{id}', [CourseController::class, 'show'])
            ->whereNumber('id')
            ->name('courses.show');
        Route::get('/{id}/statistics', [CourseController::class, 'statistics'])
            ->whereNumber('id')
            ->name('courses.statistics');

        // (Alias opsional)
        Route::get('/{id}/stats', [CourseController::class, 'statistics'])
            ->whereNumber('id');
    });

    // Moodle File Proxy
    Route::get('/moodle/file', [CourseController::class, 'proxyFile'])->name('moodle.file');

    // CHATBOT
    Route::prefix('chatbot')->group(function () {
        Route::get('/{course}', [ChatbotController::class, 'show'])
            ->whereNumber('course')
            ->name('chatbot.show');

        Route::post('/{course}', [ChatbotController::class, 'chat'])
            ->whereNumber('course')
            ->name('chatbot.chat');
    });
});

// FALLBACK (404 handler)
Route::fallback(function () {
    return redirect()->route('home');
});
