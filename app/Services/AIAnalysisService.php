<?php

namespace App\Services;

use App\Models\EyeImage;
use App\Models\AiAnalysis;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AIAnalysisService
{
    protected $apiUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->apiUrl = config('ai-services.api_url');
        $this->apiKey = config('ai-services.api_key');
    }

    public function analyzeImage(EyeImage $eyeImage)
    {
        try {
            // Vérifier que l'image existe
            if (!Storage::disk('public')->exists($eyeImage->chemin_fichier)) {
                throw new \Exception("Image non trouvée: {$eyeImage->chemin_fichier}");
            }

            // Préparer l'image pour l'API
            $imagePath = Storage::disk('public')->path($eyeImage->chemin_fichier);
            $imageData = base64_encode(file_get_contents($imagePath));

            // Appeler l'API d'analyse IA
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json'
            ])->timeout(120)->post($this->apiUrl . '/analyze', [
                'image' => $imageData,
                'image_id' => $eyeImage->id,
                'patient_id' => $eyeImage->patient_id,
                'oeil' => $eyeImage->oeil,
                'model_version' => 'v2.1.0'
            ]);

            if ($response->successful()) {
                $result = $response->json();

                return $this->saveAnalysisResult($eyeImage, $result);
            } else {
                throw new \Exception("Erreur API: " . $response->body());
            }

        } catch (\Exception $e) {
            Log::error('Erreur analyse IA: ' . $e->getMessage(), [
                'image_id' => $eyeImage->id,
                'patient_id' => $eyeImage->patient_id
            ]);

            // Mettre à jour le statut de l'image
            $eyeImage->update(['status_analyse' => 'echec']);

            throw $e;
        }
    }

    private function saveAnalysisResult(EyeImage $eyeImage, array $result)
    {
        $analysis = AiAnalysis::create([
            'eye_image_id' => $eyeImage->id,
            'consultation_id' => $eyeImage->consultation_id,
            'grade_retinopathie' => $this->mapGrade($result['severity']),
            'probabilite_normale' => $result['probabilities']['R0'] ?? 0,
            'probabilite_legere' => $result['probabilities']['R1'] ?? 0,
            'probabilite_moderee' => $result['probabilities']['R2'] ?? 0,
            'probabilite_severe' => $result['probabilities']['R3'] ?? 0,
            'probabilite_proliferante' => $result['probabilities']['R4'] ?? 0,
            'confiance_prediction' => $result['confidence'] ?? 0,
            'presence_microanevrismes' => $result['lesions']['microaneurysms'] ?? false,
            'presence_hemorragies' => $result['lesions']['hemorrhages'] ?? false,
            'presence_exsudats' => $result['lesions']['exudates'] ?? false,
            'presence_neovascularisation' => $result['lesions']['neovascularization'] ?? false,
            'presence_macular_edema' => $result['lesions']['macular_edema'] ?? false,
            'localisation_lesions' => json_encode($result['localization'] ?? []),
            'temps_traitement_ms' => $result['processing_time_ms'] ?? null,
            'model_version' => $result['model_version'] ?? 'v2.1.0'
        ]);

        // Mettre à jour le statut de l'image
        $eyeImage->update(['status_analyse' => 'terminee']);

        // Générer un rapport si nécessaire
        if (in_array($analysis->grade_retinopathie, ['R2', 'R3', 'R4'])) {
            $this->generateUrgentReport($analysis);
        }

        return $analysis;
    }

    private function mapGrade($severity)
    {
        $mapping = [
            0 => 'R0',
            1 => 'R1',
            2 => 'R2',
            3 => 'R3',
            4 => 'R4'
        ];

        return $mapping[$severity] ?? 'R0';
    }

    public function analyzeImageFromUrl($imageUrl, $consultationId, $patientId)
    {
        // Télécharger l'image depuis l'URL
        $response = Http::timeout(60)->get($imageUrl);
        
        if ($response->successful()) {
            $imageContent = $response->body();
            
            // Sauvegarder temporairement l'image
            $tempPath = 'temp/' . uniqid() . '.jpg';
            Storage::disk('public')->put($tempPath, $imageContent);

            // Créer un enregistrement EyeImage temporaire
            $eyeImage = EyeImage::create([
                'consultation_id' => $consultationId,
                'patient_id' => $patientId,
                'oeil' => 'OU',
                'chemin_fichier' => $tempPath,
                'nom_fichier_original' => basename($imageUrl),
                'status_analyse' => 'en_cours'
            ]);

            // Analyser l'image
            $analysis = $this->analyzeImage($eyeImage);

            // Nettoyer le fichier temporaire
            Storage::disk('public')->delete($tempPath);

            return $analysis;
        }

        throw new \Exception('Impossible de télécharger l\'image depuis l\'URL fournie.');
    }

    private function generateUrgentReport(AiAnalysis $analysis)
    {
        // Logique pour générer un rapport urgent
        // (à implémenter selon vos besoins)
        Log::info('Rapport urgent généré pour l\'analyse: ' . $analysis->id);
    }
}