<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PythonApiHelper
{
    private static $apiUrl = 'http://localhost:5000';
    
    /**
     * Vérifier le statut de l'API Python
     */
    public static function getApiStatus()
    {
        try {
            Log::info('Checking Python API status...');
            
            $response = Http::timeout(3)->get(self::$apiUrl . '/api/health');
            
            $isHealthy = $response->successful();
            
            Log::info('Python API status: ' . ($isHealthy ? 'healthy' : 'unhealthy'));
            
            return [
                'online' => $isHealthy,
                'status' => $isHealthy ? 'healthy' : 'unhealthy',
                'message' => $isHealthy ? 'API Python connectée' : 'API Python non disponible'
            ];
            
        } catch (\Exception $e) {
            Log::error('Python API status check failed: ' . $e->getMessage());
            
            return [
                'online' => false,
                'status' => 'offline',
                'message' => 'Impossible de se connecter à l\'API Python: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Analyser une image
     */
    public static function analyzeImage($imageData, $metadata = [])
    {
        Log::info('Analyzing image with Python API...');
        
        try {
            $payload = [
                'image_data' => $imageData,
                'metadata' => array_merge([
                    'timestamp' => now()->toISOString(),
                    'request_id' => uniqid('py_')
                ], $metadata)
            ];
            
            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ])
                ->post(self::$apiUrl . '/api/analyze', $payload);
            
            if ($response->successful()) {
                $result = $response->json();
                Log::info('Python API analysis successful');
                return $result;
            } else {
                Log::warning('Python API analysis failed: ' . $response->status());
                return [
                    'success' => false,
                    'error' => 'API returned status: ' . $response->status()
                ];
            }
            
        } catch (\Exception $e) {
            Log::error('Python API analysis error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Connection failed: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Simuler une analyse (fallback)
     */
    public static function simulateAnalysis()
    {
        Log::info('Simulating analysis (Python API fallback)');
        
        $severity = rand(0, 4);
        
        return [
            'success' => true,
            'analysis_id' => 'sim_' . time() . '_' . uniqid(),
            'model_version' => 'DR-Detection-Sim-v1.0',
            'timestamp' => now()->toISOString(),
            'results' => [
                'severity_level' => (string)$severity,
                'confidence_score' => round(0.7 + ($severity * 0.08), 3),
                'microaneurysms_count' => $severity > 0 ? rand(5, 20 * $severity) : 0,
                'hemorrhages_count' => $severity > 1 ? rand(2, 10 * ($severity - 1)) : 0,
                'hard_exudates_present' => $severity >= 2,
                'soft_exudates_present' => $severity >= 3,
                'neovascularization_present' => $severity >= 4,
                'macular_edema' => $severity >= 3,
                'processing_time_ms' => rand(1000, 3000),
                'recommendations' => self::getRecommendations($severity),
                'detailed_findings' => self::getFindings($severity)
            ]
        ];
    }
    
    private static function getRecommendations($severity)
    {
        $recommendations = [
            '0' => '✅ Aucun signe de rétinopathie diabétique détecté. Surveillance annuelle recommandée.',
            '1' => 'ℹ️ Rétinopathie diabétique légère détectée. Contrôle dans 6-12 mois.',
            '2' => '⚠️ Rétinopathie diabétique modérée détectée. Consultation ophtalmologique dans 3-6 mois.',
            '3' => '🚨 Rétinopathie diabétique sévère détectée. Consultation urgente sous 1 mois.',
            '4' => '🔥 Rétinopathie diabétique proliférante détectée. Consultation immédiate nécessaire.'
        ];
        
        return $recommendations[$severity] ?? '🔍 Consultation médicale recommandée pour évaluation.';
    }
    
    private static function getFindings($severity)
    {
        $findings = [
            '0' => 'Aucune lésion rétinopathique détectée. Rétine d\'apparence normale.',
            '1' => 'Microanévrismes isolés détectés. Aucun autre signe de rétinopathie.',
            '2' => 'Multiples microanévrismes et hémorragies présentes. Exsudats détectés.',
            '3' => 'Rétinopathie étendue avec hémorragies multiples et exsudats abondants.',
            '4' => 'Rétinopathie proliférante avec signes de néovascularisation.'
        ];
        
        return $findings[$severity] ?? 'Analyse terminée.';
    }
}