<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\SoftDeleteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdminDashboardController::class, 'landing'])->name('landing');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminDashboardController::class, 'login'])->name('login');
    Route::post('/login', [AdminDashboardController::class, 'authenticate'])->name('login.submit');

    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [AdminDashboardController::class, 'orders'])->name('orders');
    Route::get('/menu', [AdminDashboardController::class, 'menu'])->name('menu');
    Route::get('/categories', [AdminDashboardController::class, 'categories'])->name('categories');
    Route::get('/riders', [AdminDashboardController::class, 'riders'])->name('riders');
    Route::get('/customers', [AdminDashboardController::class, 'customers'])->name('customers');
    Route::get('/promos', [AdminDashboardController::class, 'promos'])->name('promos');
    Route::get('/analytics', [AdminDashboardController::class, 'analytics'])->name('analytics');
    Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');

    // Soft Delete, Trash, Restore & Permanent Delete
    Route::delete('/{type}/{id}', [SoftDeleteController::class, 'destroy'])->name('soft-delete');
    Route::get('/trash/{type?}', [SoftDeleteController::class, 'trash'])->name('trash');
    Route::post('/trash/{type}/{id}/restore', [SoftDeleteController::class, 'restore'])->name('trash.restore');
    Route::delete('/trash/{type}/{id}/force-delete', [SoftDeleteController::class, 'permanentDelete'])->name('trash.force-delete');
});
