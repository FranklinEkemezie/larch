<?php

use Illuminate\Support\Facades\Route;
use Larch\Http\Controllers\AuthenticatedSessionController;
use Larch\Http\Controllers\EntryController;
use Larch\Http\Controllers\GroupController;
use Larch\Http\Controllers\HomeController;
use Larch\Http\Controllers\NewPasswordController;
use Larch\Http\Controllers\PasswordResetLinkController;
use Larch\Http\Controllers\UserController;

Route::get('/', HomeController::class)->name('home');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/signup', [UserController::class, 'create'])->name('signup');
    Route::post('/signup', [UserController::class, 'store'])->name('signup.store');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Entries
Route::middleware('auth')->resource('entries', EntryController::class);

// Groups
Route::middleware('auth')->resource('groups', GroupController::class);
