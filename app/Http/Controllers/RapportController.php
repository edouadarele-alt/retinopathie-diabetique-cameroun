<?php

namespace App\Http\Controllers;

use App\Models\Rapport;
use App\Models\Patient;
use App\Models\EyeImage;
use App\Models\AiAnalysis;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class RapportController extends Controller
{
    /**
     * Afficher la liste des rapports
     */
    public function index()
    {
        $rapports = Rapport::with(['patient', 'medecin'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        $stats = [
            'total' => Rapport::count(),
            'this_month' => Rapport::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'urgents' => Rapport::where('niveau_urgence', 'urgent')
                ->orWhere('niveau_urgence', 'tres_urgent')
                ->count()
        ];
        
        return view('rapport.index', compact('rapports', 'stats'));
    }

    /**
     * Afficher le formulaire de création de rapport
     */
    public function create($patientId = null)
    {
        if ($patientId) {
            $patient = Patient::with(['eyeImages' => function($query) {
                $query->orderBy('created_at', 'desc');
            }])->findOrFail($patientId);
            
            $patients = collect([$patient]);
        } else {
            $patients = Patient::with(['eyeImages' => function($query) {
                $query->orderBy('created_at', 'desc');
            }])->orderBy('nom')->get();
        }
        
        return view('rapport.create', compact('patients', 'patient'));
    }

    /**
     * Créer ou mettre à jour un rapport complet à partir des analyses du patient
     */
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'analysis_id' => 'nullable|exists:ai_analyses,id',
        ]);

        DB::beginTransaction();
        try {
            $patient = Patient::findOrFail($request->patient_id);
            $medecinId = auth()->id();
            
            // Récupérer toutes les analyses du patient
            $allAnalyses = AiAnalysis::with(['eyeImage'])
                ->whereHas('eyeImage', function($query) use ($patient) {
                    $query->where('patient_id', $patient->id);
                })
                ->orderBy('created_at', 'desc')
                ->get();
            
            if ($allAnalyses->isEmpty()) {
                return redirect()->back()
                    ->with('error', 'Aucune analyse trouvée pour ce patient.');
            }
            
            // Séparer les analyses par œil
            $analysesOD = $allAnalyses->filter(function($a) {
                return $a->eyeImage && $a->eyeImage->oeil === 'OD';
            });
            
            $analysesOG = $allAnalyses->filter(function($a) {
                return $a->eyeImage && $a->eyeImage->oeil === 'OG';
            });
            
            // Dernière analyse pour chaque œil
            $derniereOD = $analysesOD->first();
            $derniereOG = $analysesOG->first();
            
            // Déterminer le grade maximum
            $grades = ['R0' => 0, 'R1' => 1, 'R2' => 2, 'R3' => 3, 'R4' => 4];
            $maxGrade = 'R0';
            $maxValue = 0;
            
            foreach ($allAnalyses as $a) {
                if (isset($grades[$a->grade_retinopathie]) && $grades[$a->grade_retinopathie] > $maxValue) {
                    $maxValue = $grades[$a->grade_retinopathie];
                    $maxGrade = $a->grade_retinopathie;
                }
            }
            
            // Déterminer le niveau d'urgence
            $urgence = $this->determinerUrgence($maxGrade);
            
            // Générer les recommandations
            $recommandations = $this->genererRecommandations($maxGrade, $patient);
            
            // Vérifier si un rapport existe déjà pour ce patient
            $existingRapport = Rapport::where('patient_id', $patient->id)->first();
            
            if ($existingRapport) {
                // Mettre à jour le rapport existant
                $existingRapport->update([
                    'consultation_id' => $request->consultation_id ?? $existingRapport->consultation_id,
                    'medecin_id' => $medecinId,
                    'user_id' => $medecinId,
                    'analysis_id' => $request->analysis_id ?? $existingRapport->analysis_id,
                    'titre' => 'Rapport d\'analyse ophtalmologique - ' . $patient->prenom . ' ' . $patient->nom,
                    'type' => 'Analyse complète',
                    'contenu' => $request->contenu ?? $existingRapport->contenu,
                    'grade_od' => $derniereOD ? $derniereOD->grade_retinopathie : $existingRapport->grade_od,
                    'grade_og' => $derniereOG ? $derniereOG->grade_retinopathie : $existingRapport->grade_og,
                    'confiance_od' => $derniereOD ? $derniereOD->confiance_prediction : $existingRapport->confiance_od,
                    'confiance_og' => $derniereOG ? $derniereOG->confiance_prediction : $existingRapport->confiance_og,
                    'lesions_od' => $this->extraireLesions($derniereOD) ?? $existingRapport->lesions_od,
                    'lesions_og' => $this->extraireLesions($derniereOG) ?? $existingRapport->lesions_og,
                    'resume_diagnostic' => $this->genererResumeDiagnostic($derniereOD, $derniereOG, $maxGrade),
                    'recommandations' => $recommandations,
                    'plan_traitement' => $this->genererPlanTraitement($maxGrade),
                    'niveau_urgence' => $urgence,
                    'prochaine_consultation_recommandee' => $this->determinerProchaineConsultation($maxGrade),
                    'referé_specialiste' => in_array($maxGrade, ['R3', 'R4']),
                    'statut' => 'finalise'
                ]);
                
                $rapport = $existingRapport;
            } else {
                // Créer un nouveau rapport
                $rapport = Rapport::create([
                    'patient_id' => $patient->id,
                    'consultation_id' => $request->consultation_id ?? null,
                    'medecin_id' => $medecinId,
                    'user_id' => $medecinId,
                    'analysis_id' => $request->analysis_id,
                    'titre' => 'Rapport d\'analyse ophtalmologique - ' . $patient->prenom . ' ' . $patient->nom,
                    'type' => 'Analyse complète',
                    'contenu' => $request->contenu ?? null,
                    'grade_od' => $derniereOD ? $derniereOD->grade_retinopathie : null,
                    'grade_og' => $derniereOG ? $derniereOG->grade_retinopathie : null,
                    'confiance_od' => $derniereOD ? $derniereOD->confiance_prediction : null,
                    'confiance_og' => $derniereOG ? $derniereOG->confiance_prediction : null,
                    'lesions_od' => $this->extraireLesions($derniereOD),
                    'lesions_og' => $this->extraireLesions($derniereOG),
                    'resume_diagnostic' => $this->genererResumeDiagnostic($derniereOD, $derniereOG, $maxGrade),
                    'recommandations' => $recommandations,
                    'plan_traitement' => $this->genererPlanTraitement($maxGrade),
                    'niveau_urgence' => $urgence,
                    'prochaine_consultation_recommandee' => $this->determinerProchaineConsultation($maxGrade),
                    'referé_specialiste' => in_array($maxGrade, ['R3', 'R4']),
                    'statut' => 'finalise'
                ]);
            }

            DB::commit();

            return redirect()->route('rapports.show', $rapport->id)
                ->with('success', 'Rapport ' . ($existingRapport ? 'mis à jour' : 'créé') . ' avec succès');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création/mise à jour rapport: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Afficher le détail d'un rapport
     */
    public function show($id)
    {
        try {
            $rapport = Rapport::with(['patient', 'medecin', 'consultation'])
                ->findOrFail($id);
            
            $patient = $rapport->patient;
            
            Log::info('Show rapport ID: ' . $id);
            Log::info('Rapport trouvé: ' . ($rapport ? 'oui' : 'non'));
            
            // Pointe vers resources/views/rapport/rapports.blade.php
            return view('rapport.rapports', compact('rapport', 'patient'));
            
        } catch (\Exception $e) {
            Log::error('Erreur show rapport: ' . $e->getMessage());
            return redirect()->route('rapports.index')
                ->with('error', 'Rapport non trouvé: ' . $e->getMessage());
        }
    } 

    /**
     * Afficher le formulaire d'édition d'un rapport
     */
    public function edit($id)
    {
        $rapport = Rapport::findOrFail($id);
        $patients = Patient::orderBy('nom')->get();
        // Modification ici pour pointer également vers le bon dossier de vues au besoin
        return view('rapport.show', compact('rapport', 'patients'));
    }

    /**
     * Mettre à jour un rapport
     */
    public function update(Request $request, $id)
    {
        $rapport = Rapport::findOrFail($id);
        
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'titre' => 'required|string|max:255',
            'resume_diagnostic' => 'nullable|string',
            'recommandations' => 'nullable|string',
            'plan_traitement' => 'nullable|string',
            'niveau_urgence' => 'required|in:routine,surveillance,urgent,tres_urgent',
            'prochaine_consultation_recommandee' => 'nullable|date',
            'referé_specialiste' => 'boolean',
            'specialiste_referent' => 'nullable|string|max:255',
            'statut' => 'required|in:brouillon,finalise,valide,archive'
        ]);

        $rapport->update([
            'patient_id' => $request->patient_id,
            'titre' => $request->titre,
            'resume_diagnostic' => $request->resume_diagnostic,
            'recommandations' => $request->recommandations,
            'plan_traitement' => $request->plan_traitement,
            'niveau_urgence' => $request->niveau_urgence,
            'prochaine_consultation_recommandee' => $request->prochaine_consultation_recommandee,
            'referé_specialiste' => $request->referé_specialiste ?? false,
            'specialiste_referent' => $request->specialiste_referent,
            'statut' => $request->statut
        ]);

        return redirect()->route('rapports.show', $rapport->id)
            ->with('success', 'Rapport mis à jour avec succès');
    }

    /**
     * Supprimer un rapport
     */
    public function destroy($id)
    {
        $rapport = Rapport::findOrFail($id);
        $rapport->delete();

        return redirect()->route('rapports.index')
            ->with('success', 'Rapport supprimé avec succès');
    }

   /**
 * Sauvegarder une info d'analyse dans un rapport (appel AJAX)
 */
public function saveFromAnalysis(Request $request)
{
    try {
        $request->validate([
            'analysis_id' => 'required|exists:ai_analyses,id',
        ]);

        $analysis = AiAnalysis::with(['eyeImage.patient', 'consultation'])
            ->findOrFail($request->analysis_id);
        
        $patient = $analysis->eyeImage->patient;
        $medecinId = auth()->id();
        
        // Récupérer toutes les analyses du patient
        $allAnalyses = AiAnalysis::with(['eyeImage'])
            ->whereHas('eyeImage', function($query) use ($patient) {
                $query->where('patient_id', $patient->id);
            })
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Séparer par œil
        $analysesOD = $allAnalyses->filter(function($a) {
            return $a->eyeImage && $a->eyeImage->oeil === 'OD';
        });
        
        $analysesOG = $allAnalyses->filter(function($a) {
            return $a->eyeImage && $a->eyeImage->oeil === 'OG';
        });
        
        $derniereOD = $analysesOD->first();
        $derniereOG = $analysesOG->first();
        
        // Déterminer le grade maximum
        $grades = ['R0' => 0, 'R1' => 1, 'R2' => 2, 'R3' => 3, 'R4' => 4];
        $maxGrade = 'R0';
        $maxValue = 0;
        
        foreach ($allAnalyses as $a) {
            if (isset($grades[$a->grade_retinopathie]) && $grades[$a->grade_retinopathie] > $maxValue) {
                $maxValue = $grades[$a->grade_retinopathie];
                $maxGrade = $a->grade_retinopathie;
            }
        }
        
        $urgence = $this->determinerUrgence($maxGrade);
        $recommandations = $this->genererRecommandations($maxGrade, $patient);
        
        // Vérifier si un rapport existe déjà pour ce patient
        $existingRapport = Rapport::where('patient_id', $patient->id)->first();
        
        if ($existingRapport) {
            // Mettre à jour le rapport existant
            $existingRapport->update([
                'consultation_id' => $analysis->consultation_id ?? $existingRapport->consultation_id,
                'medecin_id' => $medecinId,
                'user_id' => $medecinId,
                'analysis_id' => $analysis->id,
                'titre' => 'Rapport d\'analyse ophtalmologique - ' . $patient->prenom . ' ' . $patient->nom,
                'type' => 'Analyse complète',
                'grade_od' => $derniereOD ? $derniereOD->grade_retinopathie : $existingRapport->grade_od,
                'grade_og' => $derniereOG ? $derniereOG->grade_retinopathie : $existingRapport->grade_og,
                'confiance_od' => $derniereOD ? $derniereOD->confiance_prediction : $existingRapport->confiance_od,
                'confiance_og' => $derniereOG ? $derniereOG->confiance_prediction : $existingRapport->confiance_og,
                'lesions_od' => $this->extraireLesions($derniereOD) ?? $existingRapport->lesions_od,
                'lesions_og' => $this->extraireLesions($derniereOG) ?? $existingRapport->lesions_og,
                'resume_diagnostic' => $this->genererResumeDiagnostic($derniereOD, $derniereOG, $maxGrade),
                'recommandations' => $recommandations,
                'plan_traitement' => $this->genererPlanTraitement($maxGrade),
                'niveau_urgence' => $urgence,
                'prochaine_consultation_recommandee' => $this->determinerProchaineConsultation($maxGrade),
                'referé_specialiste' => in_array($maxGrade, ['R3', 'R4']),
                'statut' => 'finalise'
            ]);
            
            $rapportId = $existingRapport->id;
            $message = 'Rapport mis à jour avec succès';
        } else {
            // Créer un nouveau rapport
            $rapport = Rapport::create([
                'patient_id' => $patient->id,
                'consultation_id' => $analysis->consultation_id,
                'medecin_id' => $medecinId,
                'user_id' => $medecinId,
                'analysis_id' => $analysis->id,
                'titre' => 'Rapport d\'analyse ophtalmologique - ' . $patient->prenom . ' ' . $patient->nom,
                'type' => 'Analyse complète',
                'grade_od' => $derniereOD ? $derniereOD->grade_retinopathie : null,
                'grade_og' => $derniereOG ? $derniereOG->grade_retinopathie : null,
                'confiance_od' => $derniereOD ? $derniereOD->confiance_prediction : null,
                'confiance_og' => $derniereOG ? $derniereOG->confiance_prediction : null,
                'lesions_od' => $this->extraireLesions($derniereOD),
                'lesions_og' => $this->extraireLesions($derniereOG),
                'resume_diagnostic' => $this->genererResumeDiagnostic($derniereOD, $derniereOG, $maxGrade),
                'recommandations' => $recommandations,
                'plan_traitement' => $this->genererPlanTraitement($maxGrade),
                'niveau_urgence' => $urgence,
                'prochaine_consultation_recommandee' => $this->determinerProchaineConsultation($maxGrade),
                'referé_specialiste' => in_array($maxGrade, ['R3', 'R4']),
                'statut' => 'finalise'
            ]);
            
            $rapportId = $rapport->id;
            $message = 'Rapport créé avec succès';
        }
        
        // ===== METTRE À JOUR LES STATISTIQUES DU DASHBOARD =====
        // Mettre à jour la session avec les nouvelles statistiques
        $this->updateDashboardStats();
        
        return response()->json([
            'success' => true,
            'message' => $message,
            'rapport_id' => $rapportId,
            'redirect_url' => route('rapports.show', $rapportId)
        ]);
        
    } catch (\Exception $e) {
        Log::error('Erreur sauvegarde rapport: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Mettre à jour les statistiques du dashboard en session
 */
private function updateDashboardStats()
{
    $stats = [
        'total_patients' => \App\Models\Patient::count(),
        'total_rapports' => \App\Models\Rapport::count(),
        'total_analyses' => \App\Models\AiAnalysis::count(),
        'today_analyses' => \App\Models\AiAnalysis::whereDate('created_at', today())->count(),
        'recent_analyses' => \App\Models\AiAnalysis::with(['consultation.patient'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get(),
        'distribution' => [
            'R0' => \App\Models\AiAnalysis::where('grade_retinopathie', 'R0')->count(),
            'R1' => \App\Models\AiAnalysis::where('grade_retinopathie', 'R1')->count(),
            'R2' => \App\Models\AiAnalysis::where('grade_retinopathie', 'R2')->count(),
            'R3' => \App\Models\AiAnalysis::where('grade_retinopathie', 'R3')->count(),
            'R4' => \App\Models\AiAnalysis::where('grade_retinopathie', 'R4')->count(),
        ]
    ];
    
    session(['dashboard_stats' => $stats]);
}

   /**
     * Télécharger le rapport en PDF
     */
    public function download($id)
    {
        $rapport = Rapport::with(['patient', 'medecin'])
            ->findOrFail($id);
        
        $patient = $rapport->patient;
        
        $allAnalyses = \App\Models\AiAnalysis::with(['eyeImage'])
            ->whereHas('eyeImage', function($query) use ($patient) {
                $query->where('patient_id', $patient->id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $analysisRight = $allAnalyses->first(function($a) {
            return $a->eyeImage && $a->eyeImage->oeil === 'OD';
        });
        
        $analysisLeft = $allAnalyses->first(function($a) {
            return $a->eyeImage && $a->eyeImage->oeil === 'OG';
        });
        
        return view('rapport.download', compact('rapport', 'patient', 'analysisRight', 'analysisLeft', 'allAnalyses'));
    }

    /**
     * Générer et afficher le rapport directement en PDF pour impression
     */
    public function print($id)
    {
        $rapport = Rapport::with(['patient', 'medecin'])->findOrFail($id);
        $patient = $rapport->patient;
        
        // Récupération des analyses pour extraire l'œil droit (OD) et l'œil gauche (OG)
        $allAnalyses = \App\Models\AiAnalysis::with(['eyeImage'])
            ->whereHas('eyeImage', function($query) use ($patient) {
                $query->where('patient_id', $patient->id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $analysisRight = $allAnalyses->first(function($a) {
            return $a->eyeImage && $a->eyeImage->oeil === 'OD';
        });
        
        $analysisLeft = $allAnalyses->first(function($a) {
            return $a->eyeImage && $a->eyeImage->oeil === 'OG';
        });

        // Calcul du grade maximal
        $grades = [];
        if($analysisRight) $grades[] = intval(filter_var($analysisRight->grade_retinopathie, FILTER_SANITIZE_NUMBER_INT));
        if($analysisLeft) $grades[] = intval(filter_var($analysisLeft->grade_retinopathie, FILTER_SANITIZE_NUMBER_INT));
        $maxGradeNum = !empty($grades) ? max($grades) : 0;
        $maxGrade = 'R' . $maxGradeNum;

        // Génération des recommandations
        $recommendations = [
            'status' => $maxGradeNum > 0 ? 'Rétinopathie Diabétique Détectée' : 'Normal',
            'delaire' => $maxGradeNum >= 3 ? 'Immédiat' : ($maxGradeNum == 2 ? '3 mois' : '12 mois'),
            'urgence' => $maxGradeNum >= 3,
            'message' => 'Examen réalisé par le système automatisé LumiEyes.',
            'actions' => ['Contrôle rigoureux de la glycémie', 'Suivi ophtalmologique']
        ];

        // Charger la vue HTML révisée dans DomPDF
        $pdf = Pdf::loadView('rapport.print', compact('rapport', 'patient', 'analysisRight', 'analysisLeft', 'recommendations', 'maxGrade'));

        // Nom du fichier généré
        $filename = 'rapport_' . strtoupper($patient->nom) . '_' . now()->format('d_m_Y') . '.pdf';

        // L'utilisation de stream() ouvre le PDF dans le navigateur, prêt à être sauvegardé ou imprimé !
        return $pdf->stream($filename);
    }

    /**
     * Obtenir le rapport en JSON (pour AJAX)
     */
    public function getJson($id)
    {
        $rapport = Rapport::with(['patient', 'medecin'])->findOrFail($id);
        return response()->json($rapport);
    }

    /**
     * Exporter tous les rapports
     */
    public function exportAll()
    {
        $rapports = Rapport::with(['patient', 'medecin'])->get();
        return response()->json($rapports);
    }

    // ===== MÉTHODES PRIVÉES UTILITAIRES =====

    private function determinerUrgence($grade)
    {
        $map = [
            'R0' => 'routine',
            'R1' => 'surveillance',
            'R2' => 'surveillance',
            'R3' => 'urgent',
            'R4' => 'tres_urgent'
        ];
        return isset($map[$grade]) ? $map[$grade] : 'routine';
    }

    private function determinerProchaineConsultation($grade)
    {
        $map = [
            'R0' => now()->addYear(),
            'R1' => now()->addMonths(6),
            'R2' => now()->addMonths(3),
            'R3' => now()->addMonth(),
            'R4' => now()->addDays(7)
        ];
        return isset($map[$grade]) ? $map[$grade] : now()->addMonths(6);
    }

    private function extraireLesions($analysis)
    {
        if (!$analysis) {
            return null;
        }
        
        return [
            'microanevrismes' => isset($analysis->presence_microanevrismes) ? (bool)$analysis->presence_microanevrismes : false,
            'hemorragies' => isset($analysis->presence_hemorragies) ? (bool)$analysis->presence_hemorragies : false,
            'exsudats' => isset($analysis->presence_exsudats) ? (bool)$analysis->presence_exsudats : false,
            'neovascularisation' => isset($analysis->presence_neovascularisation) ? (bool)$analysis->presence_neovascularisation : false,
            'edeme_maculaire' => isset($analysis->presence_macular_edema) ? (bool)$analysis->presence_macular_edema : false
        ];
    }
    
    private function genererResumeDiagnostic($od, $og, $maxGrade)
    {
        $labels = [
            'R0' => 'Normal',
            'R1' => 'Rétinopathie diabétique légère',
            'R2' => 'Rétinopathie diabétique modérée',
            'R3' => 'Rétinopathie diabétique sévère',
            'R4' => 'Rétinopathie diabétique proliférante'
        ];
        
        $resume = "Résultat de l'analyse ophtalmologique :\n\n";
        
        if ($od && isset($od->grade_retinopathie)) {
            $gradeLabel = isset($labels[$od->grade_retinopathie]) ? $labels[$od->grade_retinopathie] : 'Non classifié';
            $resume .= "Œil Droit (OD) : {$gradeLabel}\n";
            if (isset($od->confiance_prediction)) {
                $resume .= "  - Confiance : " . round($od->confiance_prediction * 100) . "%\n";
            }
        }
        
        if ($og && isset($og->grade_retinopathie)) {
            $gradeLabel = isset($labels[$og->grade_retinopathie]) ? $labels[$og->grade_retinopathie] : 'Non classifié';
            $resume .= "Œil Gauche (OG) : {$gradeLabel}\n";
            if (isset($og->confiance_prediction)) {
                $resume .= "  - Confiance : " . round($og->confiance_prediction * 100) . "%\n";
            }
        }
        
        $maxLabel = isset($labels[$maxGrade]) ? $labels[$maxGrade] : 'Non classifié';
        $resume .= "\nGrade maximum détecté : {$maxGrade} - {$maxLabel}\n";
        
        return $resume;
    }

    private function genererRecommandations($grade, $patient)
    {
        $recommandations = [];
        
        $base = [
            'R0' => [
                'Aucun signe de rétinopathie diabétique détecté.',
                'Surveillance annuelle recommandée.',
                'Maintenir un bon contrôle glycémique.'
            ],
            'R1' => [
                'Rétinopathie diabétique légère détectée.',
                'Consultation ophtalmologique dans 6 mois.',
                'Optimiser le contrôle glycémique.',
                'Surveiller la pression artérielle.'
            ],
            'R2' => [
                'Rétinopathie diabétique modérée détectée.',
                'Consultation ophtalmologique dans 3 mois.',
                'Contrôle glycémique rigoureux recommandé.',
                'Évaluation de la pression artérielle et du bilan lipidique.',
                'Angiographie à discuter.'
            ],
            'R3' => [
                '🔴 RÉTINOPATHIE DIABÉTIQUE SÉVÈRE',
                'Consultation ophtalmologique urgente sous 1 mois.',
                'Contrôle glycémique intensif.',
                'Traitement antihypertenseur si nécessaire.',
                'Bilan cardiovasculaire complet.'
            ],
            'R4' => [
                '🔴🔴 RÉTINOPATHIE DIABÉTIQUE PROLIFÉRANTE - URGENCE',
                '🚨 Consultation ophtalmologique IMMÉDIATE.',
                'Panphotocoagulation rétinienne à discuter en urgence.',
                'Contrôle glycémique d\'urgence.',
                'Hospitalisation à envisager.'
            ]
        ];
        
        $recommandations = isset($base[$grade]) ? $base[$grade] : $base['R0'];
        
        if (isset($patient->type_diabete) && $patient->type_diabete === 'Type 1' && in_array($grade, ['R2', 'R3', 'R4'])) {
            $recommandations[] = 'Suivi rapproché avec l\'endocrinologue.';
        }
        
        if (isset($patient->hba1c_dernier) && $patient->hba1c_dernier > 8) {
            $recommandations[] = '⚠️ HbA1c élevée. Optimisation du traitement diabétique recommandée.';
        }
        
        return implode("\n\n", $recommandations);
    }

    private function genererPlanTraitement($grade)
    {
        $plans = [
            'R0' => "1. Surveillance annuelle\n2. Contrôle glycémique régulier\n3. Auto-examen de la vue",
            'R1' => "1. Consultation ophtalmologique dans 6 mois\n2. Contrôle glycémique renforcé\n3. Traitement antidiabétique optimisé",
            'R2' => "1. Consultation ophtalmologique dans 3 mois\n2. Contrôle glycémique strict\n3. Traitement antihypertenseur si nécessaire\n4. Bilan lipidique",
            'R3' => "1. Consultation ophtalmologique urgente (1 mois)\n2. Contrôle glycémique intensif\n3. Traitement antihypertenseur\n4. Angiographie rétinienne\n5. Laser à discuter",
            'R4' => "1. URGENCE - Consultation ophtalmologique immédiate\n2. Panphotocoagulation rétinienne\n3. Contrôle glycémique d'urgence\n4. Hospitalisation à envisager\n5. Suivi intensif"
        ];
        
        return isset($plans[$grade]) ? $plans[$grade] : $plans['R0'];
    }
}