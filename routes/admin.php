<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\AnalysisController;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/tableau-de-bord', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/utilisateurs', [UserManagementController::class, 'index'])->name('users.index');
    Route::get('/utilisateurs/{user}', [UserManagementController::class, 'show'])->name('users.show');
    Route::get('/analyses', [AnalysisController::class, 'index'])->name('analytics.index');
});