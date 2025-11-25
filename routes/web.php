<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\Admin\AuthenticatedSessionController;
use Inertia\Inertia;



// Public welcome page
Route::get('/', function () {
    return inertia('Welcome');
})->middleware('redirect.admin')->name('home');

// Admin authentication - redirect if already authenticated as admin
Route::middleware('guest:admin')->prefix('admin')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('admin.login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

// Protected admin routes - require admin authentication
Route::middleware('admin')->prefix('admin')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('admin.logout');
    Route::get('/dashboard', [UserController::class, 'index'])->name('admin.dashboard');
    Route::get('/users/search', [UserController::class, 'search'])->name('admin.users.search');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('admin.users.show');
    Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    
});

