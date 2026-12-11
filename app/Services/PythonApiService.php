<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PythonApiService
{
    private $baseUrl;

    public function __construct()
    {
        // Configurer l'URL de l'API Python
        $this->baseUrl = config('services.python_api.url', 'http://127.0.0.1:5000');
    }

    /**
     * Analyser une image avec l'IA Python
     */
    public function analyzeImage($imageData, $analysisType = 'standard')
    {
        try {
            $response = Http::timeout(30) // 30 secondes timeout
                ->post($this->baseUrl . '/api/analyze', [
                    'image_data' => $imageData,
                    'analysis_type' => $analysisType,
                    'timestamp' => now()->toISOString()
                ]);

            if ($response->successful()) {
                return $response->json();
            } else {
                Log::error('Erreur API Python: ' . $response->body());
                return null;
            }
        } catch (\Exception $e) {
            Log::error('Exception API Python: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Vérifier si l'API Python est en ligne
     */
    public function healthCheck()
    {
        try {
            $response = Http::timeout(5)
                ->get($this->baseUrl . '/api/health');
            
            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Convertir une image en base64
     */
    public function imageToBase64($imagePath)
    {
        try {
            $imageData = file_get_contents($imagePath);
            return base64_encode($imageData);
        } catch (\Exception $e) {
            Log::error('Erreur conversion image: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Télécharger une image depuis une URL et la convertir en base64
     */
    public function urlImageToBase64($imageUrl)
    {
        try {
            $response = Http::timeout(10)->get($imageUrl);
            
            if ($response->successful()) {
                return base64_encode($response->body());
            }
            
            return null;
        } catch (\Exception $e) {
            Log::error('Erreur téléchargement URL: ' . $e->getMessage());
            return null;
        }
    }
}