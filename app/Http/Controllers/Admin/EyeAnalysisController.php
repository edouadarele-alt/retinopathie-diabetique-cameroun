<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\EyeImage;
use App\Models\AiAnalysis;
use App\Models\Consultation;
use App\Services\PythonApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EyeAnalysisController extends Controller
{
    protected $pythonApiService;

    public function __construct(PythonApiService $pythonApiService)
    {
        $this->pythonApiService = $pythonApiService;
    }

    public function create($patientId)
    {
        $patient = Patient::findOrFail($patientId);
        $apiOnline = $this->pythonApiService->healthCheck();
        
        // Vérifier si le patient a déjà des analyses pour chaque œil
        $existingAnalyses = AiAnalysis::whereHas('eyeImage', function($query) use ($patientId) {
            $query->where('patient_id', $patientId);
        })->get();
        
        $rightEyeExists = $existingAnalyses->where('oeil', 'OD')->isNotEmpty();
        $leftEyeExists = $existingAnalyses->where('oeil', 'OG')->isNotEmpty();
        
        return view('nouvelle-analyse', compact('patient', 'apiOnline', 'rightEyeExists', 'leftEyeExists'));
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'patient_id' => 'required|exists:patients,id',
                'oeil' => 'required|in:OD,OG',
                'analysis_type' => 'required|in:standard,advanced,custom',
                'image' => 'required|file|image|max:10240',
                'observations' => 'nullable|string|max:500'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Vérifier si une analyse existe déjà pour cet œil
            $existingAnalysis = AiAnalysis::whereHas('eyeImage', function($query) use ($request) {
                $query->where('patient_id', $request->patient_id);
            })->where('oeil', $request->oeil)->first();

            if ($existingAnalysis) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une analyse existe déjà pour l\'œil ' . ($request->oeil === 'OD' ? 'droit' : 'gauche') . ' de ce patient.'
                ], 409);
            }

            // Vérifier l'API Python
            if (!$this->pythonApiService->healthCheck()) {
                return response()->json([
                    'success' => false,
                    'message' => 'L\'API d\'analyse IA n\'est pas disponible.'
                ], 503);
            }

            // Démarrer une transaction
            return DB::transaction(function() use ($request) {
                // Traitement de l'image
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $imagePath = $image->storeAs('eye_images', $imageName, 'public');
                
                // Trouver ou créer une consultation
                $consultation = Consultation::firstOrCreate(
                    ['patient_id' => $request->patient_id],
                    [
                        'medecin_id' => Auth::id(),
                        'date_consultation' => now(),
                        'status' => 'en_cours'
                    ]
                );
                
                // Sauvegarde de l'image
                $eyeImage = EyeImage::create([
                    'patient_id' => $request->patient_id,
                    'consultation_id' => $consultation->id,
                    'oeil' => $request->oeil,
                    'chemin_fichier' => $imagePath,
                    'nom_fichier_original' => $image->getClientOriginalName(),
                    'taille_fichier' => $image->getSize(),
                    'type_mime' => $image->getMimeType(),
                    'observations' => $request->observations,
                    'status_analyse' => 'en_cours',
                    'created_by' => Auth::id()
                ]);

                // Convertir l'image en base64
                $fullImagePath = storage_path('app/public/' . $imagePath);
                $imageBase64 = $this->pythonApiService->imageToBase64($fullImagePath);
                
                if (!$imageBase64) {
                    $eyeImage->update(['status_analyse' => 'echec']);
                    throw new \Exception('Erreur de traitement de l\'image');
                }

                // Appeler l'API Python
                $pythonResult = $this->pythonApiService->analyzeImage($imageBase64, $request->analysis_type);
                
                if (!$pythonResult || !isset($pythonResult['success']) || !$pythonResult['success']) {
                    $eyeImage->update(['status_analyse' => 'echec']);
                    throw new \Exception('Erreur lors de l\'analyse IA: ' . ($pythonResult['error'] ?? 'Erreur inconnue'));
                }

                // Mettre à jour le statut de l'image
                $eyeImage->update([
                    'status_analyse' => 'terminee',
                    'qualite_image' => $pythonResult['results']['image_dimensions'] ? 'bonne' : 'moyenne'
                ]);

                // Sauvegarde des résultats de l'analyse IA
                $aiAnalysis = $this->saveAiAnalysis($eyeImage->id, $consultation->id, $request->oeil, $pythonResult);

                // Mettre à jour le statut de la consultation
                $this->updateConsultationStatus($consultation);

                return response()->json([
                    'success' => true,
                    'message' => 'Analyse terminée avec succès',
                    'analysis_id' => $aiAnalysis->id,
                    'eye_image_id' => $eyeImage->id,
                    'consultation_id' => $consultation->id,
                    'results' => $pythonResult['results'],
                    'eye_image' => [
                        'id' => $eyeImage->id,
                        'oeil' => $eyeImage->oeil_complet,
                        'image_url' => Storage::url($imagePath),
                        'created_at' => $eyeImage->created_at->format('d/m/Y H:i')
                    ]
                ]);
            });

        } catch (\Exception $e) {
            Log::error('Erreur analyse œil : ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            
            if (isset($eyeImage)) {
                $eyeImage->update(['status_analyse' => 'echec']);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur interne du serveur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sauvegarder les résultats de l'analyse IA
     */
    private function saveAiAnalysis($eyeImageId, $consultationId, $oeil, $pythonResult)
    {
        $results = $pythonResult['results'];
        
        return AiAnalysis::create([
            'eye_image_id' => $eyeImageId,
            'consultation_id' => $consultationId,
            'oeil' => $oeil,
            'grade_retinopathie' => 'R' . $results['severity_level'],
            'probabilite_normale' => $results['probabilities']['normal'] ?? 0,
            'probabilite_legere' => $results['probabilities']['mild'] ?? 0,
            'probabilite_moderee' => $results['probabilities']['moderate'] ?? 0,
            'probabilite_severe' => $results['probabilities']['severe'] ?? 0,
            'probabilite_proliferante' => $results['probabilities']['proliferative'] ?? 0,
            'confiance_prediction' => $results['confidence_score'] ?? 0,
            'presence_microanevrismes' => ($results['microaneurysms_count'] ?? 0) > 0,
            'presence_hemorragies' => ($results['hemorrhages_count'] ?? 0) > 0,
            'presence_exsudats' => $results['hard_exudates_present'] ?? false,
            'presence_neovascularisation' => $results['neovascularization_present'] ?? false,
            'presence_macular_edema' => $results['macular_edema'] ?? false,
            'localisation_lesions' => [
                'posterior_pole' => $results['posterior_pole_involved'] ?? false,
                'mid_periphery' => $results['mid_periphery_involved'] ?? false,
                'far_periphery' => $results['far_periphery_involved'] ?? false,
                'macular_involvement' => $results['macular_involvement'] ?? false,
            ],
            'temps_traitement_ms' => $results['processing_time_ms'] ?? 0,
            'model_version' => $pythonResult['model_version'] ?? 'DR-Detection-v2.1',
        ]);
    }

    /**
     * Mettre à jour le statut de la consultation
     */
    private function updateConsultationStatus($consultation)
    {
        // Compter les analyses pour cette consultation
        $analysisCount = AiAnalysis::where('consultation_id', $consultation->id)->count();
        
        if ($analysisCount >= 2) {
            $consultation->status = 'terminee';
        } elseif ($analysisCount >= 1) {
            $consultation->status = 'en_cours';
        } else {
            $consultation->status = 'en_attente';
        }
        
        $consultation->save();
    }

    /**
     * Afficher les résultats de l'analyse
     */
    public function show($id)
    {
        $analysis = AiAnalysis::with(['eyeImage.patient', 'consultation'])
            ->findOrFail($id);
        
        // Récupérer les analyses des deux yeux pour ce patient
        $patientId = $analysis->eyeImage->patient_id;
        $bothEyes = AiAnalysis::whereHas('eyeImage', function($query) use ($patientId) {
            $query->where('patient_id', $patientId);
        })->get()->groupBy('oeil');
        
        return view('eye-analysis.show', compact('analysis', 'bothEyes'));
    }

    /**
     * Afficher toutes les analyses d'un patient
     */
    public function patientAnalyses($patientId)
    {
        $patient = Patient::findOrFail($patientId);
        
        $analyses = AiAnalysis::whereHas('eyeImage', function($query) use ($patientId) {
            $query->where('patient_id', $patientId);
        })->with(['eyeImage', 'medecinValidateur'])
          ->orderBy('created_at', 'desc')
          ->get()
          ->groupBy('oeil');
        
        // Statistiques pour le patient
        $stats = [
            'total' => $analyses->flatten()->count(),
            'right_eye' => $analyses->get('OD', collect())->count(),
            'left_eye' => $analyses->get('OG', collect())->count(),
            'last_analysis' => $analyses->flatten()->sortByDesc('created_at')->first(),
        ];
        
        return view('patient.analyses', compact('patient', 'analyses', 'stats'));
    }
}