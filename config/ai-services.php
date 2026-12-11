<?php

return [
    /*
    |--------------------------------------------------------------------------
    | AI Service Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration pour les services d'analyse IA de rétinopathie
    |
    */

    // Service principal
    'api_url' => env('AI_API_URL', 'https://api.retinopathy-ai.com/v1'),
    'api_key' => env('AI_API_KEY'),
    
    // Service de secours
    'fallback_api_url' => env('AI_FALLBACK_API_URL', 'https://backup.retinopathy-ai.com/v1'),
    'fallback_api_key' => env('AI_FALLBACK_API_KEY'),

    // Paramètres du modèle
    'model_version' => env('AI_MODEL_VERSION', 'v2.1.0'),
    'confidence_threshold' => env('AI_CONFIDENCE_THRESHOLD', 0.85),
    
    // Seuils pour les alertes
    'urgent_severity' => ['R3', 'R4'],
    'moderate_severity' => ['R2'],
    
    // Configuration du traitement par lots
    'batch_size' => env('AI_BATCH_SIZE', 10),
    'batch_timeout' => env('AI_BATCH_TIMEOUT', 300),
    
    // Cache des résultats
    'cache_duration' => env('AI_CACHE_DURATION', 3600), // en secondes
    
    // Logging
    'log_analysis' => env('AI_LOG_ANALYSIS', true),
    'log_level' => env('AI_LOG_LEVEL', 'info'),
    
    // Validation médicale requise
    'require_medical_validation' => env('AI_REQUIRE_MEDICAL_VALIDATION', true),
    
    // Format de réponse
    'response_format' => [
        'include_probabilities' => true,
        'include_lesions' => true,
        'include_localization' => true,
        'include_heatmap' => true
    ]
];