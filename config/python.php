<?php

return [
    'api_url' => env('PYTHON_API_URL', 'http://localhost:5000'),
    'timeout' => env('PYTHON_API_TIMEOUT', 120),
    'enabled' => env('ENABLE_PYTHON_API', false),
    
    'endpoints' => [
        'analyze' => '/api/analyze',
        'health' => '/api/health',
        'models' => '/api/models',
    ],
];