<?php

use App\Http\Controllers\Api\ImageAnalysisController;
use App\Http\Controllers\Api\PatientDataController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Routes publiques
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/register', [AuthController::class, 'register']);
    
    // Routes protégées par API token
    Route::middleware(['auth:api'])->group(function () {
        // Analyse d'images
        Route::prefix('analysis')->group(function () {
            Route::post('/upload', [ImageAnalysisController::class, 'uploadAndAnalyze']);
            Route::post('/direct', [ImageAnalysisController::class, 'analyzeDirectly']);
            Route::post('/batch', [ImageAnalysisController::class, 'batchAnalyze']);
            Route::get('/status/{imageId}', [ImageAnalysisController::class, 'getAnalysisStatus']);
            Route::get('/results/{analysisId}', [ImageAnalysisController::class, 'getAnalysisResults']);
        });
        
        // Données patients
        Route::prefix('patients')->group(function () {
            Route::get('/', [PatientDataController::class, 'index']);
            Route::post('/', [PatientDataController::class, 'store']);
            Route::get('/{patient}', [PatientDataController::class, 'show']);
            Route::put('/{patient}', [PatientDataController::class, 'update']);
            Route::delete('/{patient}', [PatientDataController::class, 'destroy']);
            Route::get('/{patient}/analyses', [PatientDataController::class, 'patientAnalyses']);
            Route::get('/{patient}/statistics', [PatientDataController::class, 'patientStatistics']);
        });
        
        // Consultation des résultats
        Route::prefix('results')->group(function () {
            Route::get('/', [ResultController::class, 'index']);
            Route::get('/recent', [ResultController::class, 'recent']);
            Route::get('/urgent', [ResultController::class, 'urgent']);
            Route::get('/statistics', [ResultController::class, 'statistics']);
        });
        
        // Export de données
        Route::prefix('export')->group(function () {
            Route::get('/analyses', [ExportController::class, 'analyses']);
            Route::get('/patients', [ExportController::class, 'patients']);
            Route::get('/reports', [ExportController::class, 'reports']);
        });
    });
    
    // Webhooks pour les services externes
    Route::prefix('webhooks')->group(function () {
        Route::post('/ai-service/callback', [WebhookController::class, 'aiServiceCallback']);
        Route::post('/payment/callback', [WebhookController::class, 'paymentCallback']);
    });

    
});