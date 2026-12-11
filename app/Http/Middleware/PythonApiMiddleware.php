<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PythonApiMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Log de la requête pour débogage
        Log::info('Python API Request', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'content_type' => $request->header('Content-Type'),
            'has_image' => $request->has('image_data'),
            'client_ip' => $request->ip()
        ]);
        
        // Continuer avec la requête
        $response = $next($request);
        
        // Ajouter les headers CORS
        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-CSRF-TOKEN, X-Request-ID');
        
        // Ajouter des headers de débogage
        $response->headers->set('X-Python-API-Version', '1.0.0');
        $response->headers->set('X-Request-ID', $request->header('X-Request-ID') ?? uniqid());
        
        return $response;
    }
}