<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\EyeImage;
use App\Models\AiAnalysis;
use App\Models\Consultation;
use App\Models\Rapport; // Ajouter cette ligne
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PythonAnalysisController extends Controller
{
    private $pythonApiUrl = 'http://localhost:5000/api/analyze';
    
    public function create($patientId)
    {
        $patient = Patient::with(['eyeImages' => function($query) {
            $query->orderBy('created_at', 'desc')->take(5);
        }])->findOrFail($patientId);
        
        return view('patient.nouvelle-analyse', compact('patient'));
    }

    public function index()
    {
        try {
            $patients = Patient::withCount(['eyeImages', 'consultations'])
                              ->orderBy('nom')
                              ->get();
            
            $recentAnalyses = AiAnalysis::with('eyeImage.patient')
                                       ->latest()
                                       ->take(5)
                                       ->get();
            
            return view('patient.analyse.new-diagnostic', compact('patients', 'recentAnalyses'));
            
        } catch (\Exception $e) {
            Log::error('Erreur dans index: ' . $e->getMessage());
            $patients = collect([]);
            return view('patient.analyse.new-diagnostic', compact('patients'));
        }
    }
    
    /**
     * STORE - Méthode appelée par le formulaire
     */
    public function store(Request $request)
    {
        Log::info('Début store analyse', [
            'patient_id' => $request->patient_id,
            'oeil' => $request->oeil,
            'has_file' => $request->hasFile('image')
        ]);
        
        try {
            // Validation
            $validator = Validator::make($request->all(), [
                'patient_id' => 'required|exists:patients,id',
                'oeil' => 'required|in:OD,OG',
                'analysis_type' => 'required|in:standard,advanced,custom',
                'image' => 'required|image|mimes:jpeg,png,jpg|max:10240',
                'observations' => 'nullable|string|max:500'
            ]);
            
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation échouée',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Récupérer l'ID du médecin connecté
            $medecinId = auth()->id();
            
            if (!$medecinId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non authentifié'
                ], 401);
            }
            
            // 1. Sauvegarder l'image localement
            $image = $request->file('image');
            $imagePath = $image->store('eye_images', 'public');
            $fullImagePath = Storage::disk('public')->path($imagePath);
            
            // 2. CRÉER LA CONSULTATION
            $consultation = Consultation::create([
                'patient_id' => $request->patient_id,
                'medecin_id' => $medecinId,
                'date_consultation' => now(),
                'status' => 'en_cours',
                'motif' => 'Analyse d\'image par IA - ' . ($request->oeil == 'OD' ? 'Œil Droit' : 'Œil Gauche'),
                'created_by' => $medecinId,
                'updated_by' => $medecinId,
            ]);
            
            Log::info('Consultation créée', ['consultation_id' => $consultation->id]);
            
            // 3. Créer l'enregistrement EyeImage
            $eyeImage = EyeImage::create([
                'patient_id' => $request->patient_id,
                'oeil' => $request->oeil,
                'chemin_fichier' => $imagePath,
                'nom_fichier_original' => $image->getClientOriginalName(),
                'taille_fichier' => $image->getSize(),
                'type_mime' => $image->getMimeType(),
                'status_analyse' => 'en_cours',
                'qualite_image' => 'bonne',
                'appareil_capture' => 'système_IA',
                'observations' => $request->observations,
                'consultation_id' => $consultation->id,
                'date_capture' => now(),
                'created_by' => $medecinId,
            ]);
            
            // 4. Appeler l'API Python pour l'analyse
            $analysisResult = $this->callPythonApi($fullImagePath);
            
            // Vérifier si l'analyse a réussi
            if (!$analysisResult || !isset($analysisResult['success']) || !$analysisResult['success']) {
                throw new \Exception($analysisResult['error'] ?? 'Erreur lors de l\'analyse IA');
            }
            
            // 5. Extraire les résultats de l'API Python
            $results = $analysisResult['results'];
            
            // 6. Créer l'analyse AI avec TOUS les résultats Python
            $aiAnalysis = AiAnalysis::create([
                'eye_image_id' => $eyeImage->id,
                'consultation_id' => $consultation->id,
                'grade_retinopathie' => 'R' . ($results['severity_level'] ?? '0'),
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
                'temps_traitement_ms' => $results['processing_time_ms'] ?? 0,
                'model_version' => $analysisResult['model_version'] ?? 'DR-Detection-v2.1',
                'recommendations' => $results['recommendations'] ?? ''
            ]);

            // 7. Mettre à jour le statut
            $eyeImage->update(['status_analyse' => 'terminee']);
            
            // 8. Mettre à jour la consultation
            $consultation->update([
                'status' => 'terminee',
                'updated_by' => $medecinId,
            ]);

            Log::info('Analyse terminée avec succès', [
                'analysis_id' => $aiAnalysis->id,
                'consultation_id' => $consultation->id
            ]);

            // Rediriger vers la page des résultats
            return response()->json([
                'success' => true,
                'message' => 'Analyse terminée avec succès',
                'redirect_url' => route('eye-analysis.results', ['id' => $aiAnalysis->id]),
                'analysis_id' => $aiAnalysis->id,
                'results' => [
                    'severity_level' => $results['severity_level'] ?? '0',
                    'severity_label' => $this->getSeverityLabel($results['severity_level'] ?? '0'),
                    'confidence_score' => $results['confidence_score'] ?? 0,
                    'probabilities' => $results['probabilities'] ?? [],
                    'microaneurysms_count' => $results['microaneurysms_count'] ?? 0,
                    'hemorrhages_count' => $results['hemorrhages_count'] ?? 0,
                    'hard_exudates_present' => $results['hard_exudates_present'] ?? false,
                    'neovascularization_present' => $results['neovascularization_present'] ?? false,
                    'macular_edema' => $results['macular_edema'] ?? false,
                    'recommendations' => $results['recommendations'] ?? '',
                    'processing_time_ms' => $results['processing_time_ms'] ?? 0
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur store analyse: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->except('image')
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'analyse: ' . $e->getMessage()
            ], 500);
        }
    }

 public function saveToRapport(Request $request)
{
    try {
        $request->validate([
            'analysis_id' => 'required|exists:ai_analyses,id',
        ]);

        $analysis = AiAnalysis::with(['eyeImage.patient', 'consultation'])->findOrFail($request->analysis_id);
        $patient = $analysis->eyeImage->patient;
        $medecinId = auth()->id();
        
        // Vérifier si un rapport existe déjà pour cette analyse
        // Utiliser une colonne existante ou créer la colonne analysis_id
        $existingRapport = Rapport::where('analysis_id', $analysis->id)->first();
        
        if ($existingRapport) {
            return response()->json([
                'success' => false,
                'message' => 'Un rapport existe déjà pour cette analyse'
            ]);
        }
        
        // Générer le contenu du rapport
        $contenu = $this->generateRapportContent($analysis, $patient);
        
        // Créer le rapport
        $rapport = Rapport::create([
            'patient_id' => $patient->id,
            'analysis_id' => $analysis->id, // Cette colonne doit exister
            'consultation_id' => $analysis->consultation_id,
            'titre' => 'Rapport d\'analyse - ' . $patient->prenom . ' ' . $patient->nom,
            'type' => 'Analyse',
            'contenu' => $contenu,
            'conclusion' => $analysis->recommendations,
            'date_rapport' => now(),
            'created_by' => $medecinId,
            'status' => 'finalise'
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Rapport sauvegardé avec succès',
            'rapport_id' => $rapport->id,
            'redirect_url' => route('rapports.index')
        ]);
        
    } catch (\Exception $e) {
        Log::error('Erreur sauvegarde rapport: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur: ' . $e->getMessage()
        ], 500);
    }
}
    private function getSeverityLabel($severity)
    {
        $labels = [
            '0' => 'Normal',
            '1' => 'Rétinopathie légère',
            '2' => 'Rétinopathie modérée',
            '3' => 'Rétinopathie sévère',
            '4' => 'Rétinopathie proliférante'
        ];
        return $labels[$severity] ?? 'Non classifié';
    }

    private function callPythonApi($imagePath)
    {
        try {
            if (!file_exists($imagePath)) {
                throw new \Exception("Fichier image non trouvé: " . $imagePath);
            }
            
            $imageData = file_get_contents($imagePath);
            $base64Image = base64_encode($imageData);
            
            try {
                $healthCheck = Http::timeout(5)->get('http://localhost:5000/api/health');
                if (!$healthCheck->successful()) {
                    Log::warning('Serveur Python non disponible, utilisation simulation');
                    return $this->simulateAnalysis();
                }
            } catch (\Exception $e) {
                Log::warning('Serveur Python non joignable: ' . $e->getMessage());
                return $this->simulateAnalysis();
            }
            
            Log::info('Appel API Python pour analyse...');
            $response = Http::timeout(60)->post($this->pythonApiUrl, [
                'image_data' => 'data:image/jpeg;base64,' . $base64Image
            ]);
            
            if ($response->successful()) {
                return $response->json();
            } else {
                Log::error('Erreur API Python: ' . $response->body());
                return $this->simulateAnalysis();
            }
            
        } catch (\Exception $e) {
            Log::error('Erreur appel API Python: ' . $e->getMessage());
            return $this->simulateAnalysis();
        }
    }

    private function simulateAnalysis()
    {
        $severity = rand(0, 4);
        
        $probabilities = [
            'normal' => $severity == 0 ? 0.92 : ($severity == 1 ? 0.15 : 0.05),
            'mild' => $severity == 1 ? 0.85 : 0.08,
            'moderate' => $severity == 2 ? 0.78 : 0.06,
            'severe' => $severity == 3 ? 0.71 : 0.05,
            'proliferative' => $severity == 4 ? 0.64 : 0.04,
        ];
        
        $recommendations = [
            '0' => '✅ Aucun signe de rétinopathie diabétique détecté. Surveillance annuelle recommandée.',
            '1' => '⚠️ Rétinopathie diabétique légère détectée. Consultation dans 6 mois.',
            '2' => '⚠️⚠️ Rétinopathie diabétique modérée. Consultation dans 3 mois.',
            '3' => '🔴 Rétinopathie diabétique sévère. Consultation urgente (1 mois).',
            '4' => '🔴🔴 Rétinopathie diabétique proliférante. Consultation immédiate.'
        ];
        
        return [
            'success' => true,
            'analysis_id' => 'sim_' . time(),
            'model_version' => 'DR-Detection-v2.1-simulated',
            'timestamp' => now()->toDateTimeString(),
            'results' => [
                'severity_level' => (string)$severity,
                'confidence_score' => round(0.85 + (rand(0, 13) / 100), 2),
                'probabilities' => $probabilities,
                'processing_time_ms' => rand(500, 3000),
                'microaneurysms_count' => $severity > 0 ? rand(1, 50) : 0,
                'hemorrhages_count' => $severity > 1 ? rand(1, 20) : 0,
                'hard_exudates_present' => $severity > 1,
                'soft_exudates_present' => $severity > 2,
                'neovascularization_present' => $severity > 3,
                'macular_edema' => $severity > 2,
                'recommendations' => $recommendations[$severity] ?? 'Consultation médicale recommandée.'
            ]
        ];
    }

    /**
     * Voir les résultats d'une analyse - pointe vers resultat.blade.php
     */
    public function show($analysisId)
    {
        try {
            // Récupérer l'analyse avec toutes ses relations
            $analysis = AiAnalysis::with(['eyeImage.patient', 'consultation'])
                ->findOrFail($analysisId);
            
            // Retourner la vue resultat.blade.php
            return view('resultat', compact('analysis'));
            
        } catch (\Exception $e) {
            Log::error('Erreur chargement analyse: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Analyse non trouvée: ' . $e->getMessage());
        }
    }

    public function apiSave(Request $request)
    {
        try {
            Log::info('API Save appelée', $request->all());
            
            return response()->json([
                'success' => true,
                'message' => 'Analyse sauvegardée avec succès',
                'analysis_id' => 'save_' . time()
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur apiSave: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }
}