<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImageUploadRequest;
use App\Jobs\ProcessRetinaImage;
use App\Models\EyeImage;
use App\Models\AiAnalysis;
use App\Services\AIAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageAnalysisController extends Controller
{
    protected $aiService;

    public function __construct(AIAnalysisService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function uploadAndAnalyze(ImageUploadRequest $request)
    {
        try {
            $consultationId = $request->input('consultation_id');
            $patientId = $request->input('patient_id');
            $oeil = $request->input('oeil', 'OU');

            // Sauvegarder l'image
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('retina_images/original', $fileName, 'public');

            // Créer l'enregistrement de l'image
            $eyeImage = EyeImage::create([
                'consultation_id' => $consultationId,
                'patient_id' => $patientId,
                'oeil' => $oeil,
                'chemin_fichier' => $path,
                'nom_fichier_original' => $file->getClientOriginalName(),
                'taille_fichier' => $file->getSize(),
                'type_mime' => $file->getMimeType(),
                'qualite_image' => 'bonne',
                'status_analyse' => 'en_cours',
                'created_by' => auth()->id()
            ]);

            // Démarrer le traitement en arrière-plan
            ProcessRetinaImage::dispatch($eyeImage);

            return response()->json([
                'success' => true,
                'message' => 'Image téléchargée avec succès. Analyse en cours.',
                'data' => [
                    'image_id' => $eyeImage->id,
                    'status' => 'processing'
                ]
            ], 202);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du téléchargement de l\'image.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getAnalysisStatus($imageId)
    {
        $eyeImage = EyeImage::findOrFail($imageId);
        
        $analysis = AiAnalysis::where('eye_image_id', $imageId)->first();

        return response()->json([
            'success' => true,
            'data' => [
                'image_status' => $eyeImage->status_analyse,
                'analysis' => $analysis,
                'created_at' => $eyeImage->created_at,
                'updated_at' => $eyeImage->updated_at
            ]
        ]);
    }

    public function analyzeDirectly(Request $request)
    {
        $request->validate([
            'image_url' => 'required|url',
            'consultation_id' => 'required|exists:consultations,id',
            'patient_id' => 'required|exists:patients,id'
        ]);

        try {
            $result = $this->aiService->analyzeImageFromUrl(
                $request->image_url,
                $request->consultation_id,
                $request->patient_id
            );

            return response()->json([
                'success' => true,
                'data' => $result
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'analyse de l\'image.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function batchAnalyze(Request $request)
    {
        $request->validate([
            'image_ids' => 'required|array',
            'image_ids.*' => 'exists:eye_images,id'
        ]);

        $results = [];

        foreach ($request->image_ids as $imageId) {
            $eyeImage = EyeImage::find($imageId);
            
            if ($eyeImage && $eyeImage->status_analyse === 'en_attente') {
                ProcessRetinaImage::dispatch($eyeImage);
                $results[] = [
                    'image_id' => $imageId,
                    'status' => 'queued'
                ];
            }
        }

        return response()->json([
            'success' => true,
            'message' => count($results) . ' images mises en file d\'attente pour analyse.',
            'data' => $results
        ]);
    }
}