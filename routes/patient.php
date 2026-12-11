<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Patient\DashboardController;
use App\Http\Controllers\Patient\UploadController;
use App\Http\Controllers\Patient\HistoryController;

Route::middleware(['auth', 'role:patient'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/tableau-de-bord', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/upload', [UploadController::class, 'index'])->name('upload.index');
    Route::post('/upload', [UploadController::class, 'store'])->name('upload.store');
    Route::get('/historique', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/historique/{analysis}', [HistoryController::class, 'show'])->name('history.show');
});