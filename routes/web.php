<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\SubjectController;

// Authentication Routes
Route::get('/login', [GoogleAuthController::class, 'showLogin'])->name('auth.login');
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/logout', [GoogleAuthController::class, 'logout'])->name('auth.logout');

// Protected Routes
Route::middleware(['auth.faculty'])->group(function () {
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // Subject Management Routes
    Route::resource('subjects', SubjectController::class);
    Route::post('/subjects/sync', [SubjectController::class, 'sync'])->name('subjects.sync');
});
