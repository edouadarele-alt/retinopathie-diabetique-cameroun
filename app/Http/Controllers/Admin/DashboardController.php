<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Support\Facades\Schema;
use App\Models\AiAnalysis;
use App\Models\Consultation;
use App\Models\EyeImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Rapport; 

class DashboardController extends Controller
{
    /**
     * Afficher le tableau de bord admin
     */
    public function index()
    {
        // Récupérer les statistiques de base
        $stats = [
            'users' => User::count(),
            'patients' => Patient::count(),
            'analyses' => AiAnalysis::count(),
            'reports' => Consultation::where('status', 'terminee')->count(),
            'pending_analyses' => AiAnalysis::whereNull('valide_par_medecin')->count(),
            'active_doctors' => User::whereIn('role', ['medecin', 'ophtalmologue'])
                                   ->where('is_active', true)
                                   ->count(),
        ];

        // Nombre total de patients
        $totalPatients = Patient::count();
        
        // Nombre total d'analyses UNIQUES par patient et par œil (la plus récente seulement)
        $totalAnalyses = $this->getUniqueAnalysesCount();
        
        // Nombre total de rapports
        $totalReports = $this->getTotalReports();

        // Récupérer UNIQUEMENT la dernière analyse par patient et par œil
        $recentAnalyses = $this->getLatestAnalysesPerEye();
        
        // Distribution des diagnostics par grade (UNIQUEMENT les dernières analyses)
        $distribution = $this->getUniqueDistribution();
        
        // Nombre de cas urgents (R3 et R4 non validés) - UNIQUEMENT les dernières analyses
        $urgentCases = $this->getUniqueUrgentCases();

        // Activité récente
        $recentActivities = $this->getRecentActivities();

        return view('admin.dashboard', compact(
            'stats',
            'recentActivities',
            'totalPatients',
            'totalAnalyses',
            'recentAnalyses',
            'distribution',
            'urgentCases',
            'totalReports'
        ));
    }

    /**
     * Récupérer le nombre total de rapports
     */
    private function getTotalReports()
    {
        if (!class_exists('App\Models\Rapport')) {
            return 0;
        }

        try {
            return Rapport::count();
        } catch (\Exception $e) {
            return 0;
        }
    }
    /**
     * Récupérer le nombre d'analyses UNIQUES (une par patient et par œil)
     */
    private function getUniqueAnalysesCount()
    {
        // Récupérer les IDs des dernières analyses par patient et œil
        $latestIds = $this->getLatestAnalysisIds();
        return $latestIds->count();
    }

    /**
     * Récupérer la dernière analyse par patient et par œil
     */
    private function getLatestAnalysesPerEye()
    {
        $latestIds = $this->getLatestAnalysisIds();
        
        if ($latestIds->isEmpty()) {
            return AiAnalysis::with(['eyeImage.patient', 'consultation.patient'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        }
        
        return AiAnalysis::with(['eyeImage.patient', 'consultation.patient'])
            ->whereIn('id', $latestIds)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    /**
     * Récupérer la distribution UNIQUEMENT depuis les dernières analyses
     */
    private function getUniqueDistribution()
    {
        $distribution = ['R0' => 0, 'R1' => 0, 'R2' => 0, 'R3' => 0, 'R4' => 0];
        
        $latestIds = $this->getLatestAnalysisIds();
        
        if ($latestIds->isNotEmpty()) {
            $analyses = AiAnalysis::whereIn('id', $latestIds)->get();
            
            foreach ($analyses as $analysis) {
                $grade = $analysis->grade_retinopathie ?? 'R0';
                if (isset($distribution[$grade])) {
                    $distribution[$grade]++;
                }
            }
        }
        
        return $distribution;
    }

    /**
     * Récupérer les cas urgents UNIQUEMENT depuis les dernières analyses
     */
    private function getUniqueUrgentCases()
    {
        $latestIds = $this->getLatestAnalysisIds();
        
        if ($latestIds->isEmpty()) {
            return 0;
        }
        
        return AiAnalysis::whereIn('id', $latestIds)
            ->whereIn('grade_retinopathie', ['R3', 'R4'])
            ->whereNull('valide_par_medecin')
            ->count();
    }

    /**
     * Récupérer les IDs des dernières analyses par patient et œil
     * Cette méthode fonctionne avec ou sans colonne 'oeil'
     */
    private function getLatestAnalysisIds()
    {
        // Vérifier si la colonne 'oeil' existe dans la table ai_analyses
        $hasOeilColumn = Schema::hasColumn('ai_analyses', 'oeil');
        
        if ($hasOeilColumn) {
            // Méthode avec colonne 'oeil' (recommandé)
            $ids = DB::table('ai_analyses as a1')
                ->select(DB::raw('MAX(a1.id) as id'))
                ->join('eye_images', 'a1.eye_image_id', '=', 'eye_images.id')
                ->groupBy('eye_images.patient_id', 'a1.oeil')
                ->pluck('id');
        } else {
            // Méthode alternative sans colonne 'oeil'
            // Grouper par patient pour ne garder que la dernière analyse
            $ids = DB::table('ai_analyses as a1')
                ->select(DB::raw('MAX(a1.id) as id'))
                ->join('eye_images', 'a1.eye_image_id', '=', 'eye_images.id')
                ->groupBy('eye_images.patient_id')
                ->pluck('id');
        }
        
        return $ids;
    }

    /**
     * Récupérer les activités récentes sans redondance
     */
    private function getRecentActivities($limit = 10)
    {
        $activities = collect();

        // Récupérer les IDs des dernières analyses
        $latestIds = $this->getLatestAnalysisIds();
        
        // Dernières analyses UNIQUES
        if ($latestIds->isNotEmpty()) {
            $recentAnalyses = AiAnalysis::with(['eyeImage.patient', 'consultation.patient', 'medecinValidateur'])
                ->whereIn('id', $latestIds)
                ->latest()
                ->take(5)
                ->get()
                ->map(function($analysis) {
                    // Récupérer le nom du patient
                    $patientName = '';
                    if ($analysis->eyeImage && $analysis->eyeImage->patient) {
                        $patientName = $analysis->eyeImage->patient->nom . ' ' . $analysis->eyeImage->patient->prenom;
                    } elseif ($analysis->consultation && $analysis->consultation->patient) {
                        $patientName = $analysis->consultation->patient->nom . ' ' . $analysis->consultation->patient->prenom;
                    }
                    
                    // Récupérer l'œil
                    $oeilLabel = $analysis->oeil ?? 'OD';
                    $oeilLabel = $oeilLabel === 'OD' ? 'Droit' : 'Gauche';
                    
                    // Récupérer le grade
                    $grade = $analysis->grade_retinopathie ?? 'N/A';
                    
                    return [
                        'user' => $patientName ?: 'Patient inconnu',
                        'action' => "Analyse œil {$oeilLabel} - Grade {$grade}",
                        'time' => $analysis->created_at->diffForHumans(),
                        'type' => 'analysis',
                        'icon' => 'analysis',
                        'grade' => $grade,
                        'oeil' => $oeilLabel
                    ];
                });
                
            $activities = $recentAnalyses;
        } else {
            // Fallback: récupérer les dernières analyses normales
            $recentAnalyses = AiAnalysis::with(['eyeImage.patient', 'consultation.patient', 'medecinValidateur'])
                ->latest()
                ->take(5)
                ->get()
                ->map(function($analysis) {
                    $patientName = '';
                    if ($analysis->eyeImage && $analysis->eyeImage->patient) {
                        $patientName = $analysis->eyeImage->patient->nom . ' ' . $analysis->eyeImage->patient->prenom;
                    } elseif ($analysis->consultation && $analysis->consultation->patient) {
                        $patientName = $analysis->consultation->patient->nom . ' ' . $analysis->consultation->patient->prenom;
                    }
                    
                    $grade = $analysis->grade_retinopathie ?? 'N/A';
                    
                    return [
                        'user' => $patientName ?: 'Patient inconnu',
                        'action' => "Analyse - Grade {$grade}",
                        'time' => $analysis->created_at->diffForHumans(),
                        'type' => 'analysis',
                        'icon' => 'analysis',
                        'grade' => $grade
                    ];
                });
                
            $activities = $recentAnalyses;
        }

        // Derniers patients ajoutés
        $recentPatients = Patient::latest()
            ->take(5)
            ->get()
            ->map(function($patient) {
                return [
                    'user' => $patient->nom . ' ' . $patient->prenom,
                    'action' => 'a été enregistré comme nouveau patient',
                    'time' => $patient->created_at->diffForHumans(),
                    'type' => 'patient',
                    'icon' => 'patient'
                ];
            });

        // Derniers utilisateurs ajoutés
        $recentUsers = User::latest()
            ->take(3)
            ->get()
            ->map(function($user) {
                return [
                    'user' => $user->name,
                    'action' => 'a rejoint la plateforme en tant que ' . $user->role,
                    'time' => $user->created_at->diffForHumans(),
                    'type' => 'user',
                    'icon' => 'user'
                ];
            });

        // Fusionner et trier par date
        $activities = $activities
            ->concat($recentPatients)
            ->concat($recentUsers)
            ->sortByDesc('time')
            ->take($limit);

        return $activities->values()->toArray();
    }

    /**
     * Afficher les statistiques détaillées
     */
    public function statistics()
    {
        // Statistiques par région
        $patientsByRegion = Patient::select('region')
            ->selectRaw('COUNT(*) as count')
            ->whereNotNull('region')
            ->groupBy('region')
            ->get()
            ->map(function($item) {
                return [
                    'region' => $item->region ?: 'Non spécifié',
                    'count' => $item->count
                ];
            });

        // Statistiques par type de diabète
        $patientsByDiabetesType = Patient::select('type_diabete')
            ->selectRaw('COUNT(*) as count')
            ->whereNotNull('type_diabete')
            ->groupBy('type_diabete')
            ->get()
            ->map(function($item) {
                return [
                    'type' => $item->type_diabete ?: 'Non spécifié',
                    'count' => $item->count
                ];
            });

        // Statistiques des analyses par grade (UNIQUEMENT les dernières analyses)
        $analysesByGrade = $this->getUniqueDistribution();
        
        // Convertir en format pour la vue
        $analysesByGradeFormatted = collect($analysesByGrade)->map(function($count, $grade) {
            return [
                'grade' => $grade,
                'count' => $count
            ];
        })->values();

        // Évolution mensuelle des analyses (6 derniers mois) - UNIQUEMENT les dernières analyses
        $latestIds = $this->getLatestAnalysisIds();
        $monthlyAnalyses = collect();
        
        if ($latestIds->isNotEmpty()) {
            $monthlyAnalyses = AiAnalysis::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month')
                ->selectRaw('COUNT(*) as count')
                ->whereIn('id', $latestIds)
                ->where('created_at', '>=', now()->subMonths(6))
                ->groupBy('month')
                ->orderBy('month')
                ->get()
                ->map(function($item) {
                    return [
                        'month' => $item->month,
                        'count' => $item->count
                    ];
                });
        } else {
            // Fallback
            $monthlyAnalyses = AiAnalysis::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month')
                ->selectRaw('COUNT(*) as count')
                ->where('created_at', '>=', now()->subMonths(6))
                ->groupBy('month')
                ->orderBy('month')
                ->get()
                ->map(function($item) {
                    return [
                        'month' => $item->month,
                        'count' => $item->count
                    ];
                });
        }

        // Statistiques des validations - UNIQUEMENT les dernières analyses
        $validatedCount = 0;
        $pendingCount = 0;
        
        if ($latestIds->isNotEmpty()) {
            $validatedCount = AiAnalysis::whereIn('id', $latestIds)
                ->whereNotNull('valide_par_medecin')
                ->count();
            $pendingCount = AiAnalysis::whereIn('id', $latestIds)
                ->whereNull('valide_par_medecin')
                ->count();
        } else {
            $validatedCount = AiAnalysis::whereNotNull('valide_par_medecin')->count();
            $pendingCount = AiAnalysis::whereNull('valide_par_medecin')->count();
        }
        
        $validationStats = [
            'validated' => $validatedCount,
            'pending' => $pendingCount,
            'validation_rate' => $this->calculateValidationRate($validatedCount, $pendingCount)
        ];

        return view('admin.statistics', compact(
            'patientsByRegion',
            'patientsByDiabetesType',
            'analysesByGradeFormatted',
            'monthlyAnalyses',
            'validationStats'
        ));
    }

    /**
     * Calculer le taux de validation des analyses
     */
    private function calculateValidationRate($validated = null, $pending = null)
    {
        if ($validated === null && $pending === null) {
            $total = AiAnalysis::count();
            if ($total === 0) return 0;
            
            $validated = AiAnalysis::whereNotNull('valide_par_medecin')->count();
            return round(($validated / $total) * 100, 1);
        }
        
        $total = $validated + $pending;
        if ($total === 0) return 0;
        
        return round(($validated / $total) * 100, 1);
    }

    /**
     * Afficher la liste des analyses (pour la vue admin)
     */
    public function analyses()
    {
        // Récupérer toutes les analyses UNIQUES avec pagination
        $latestIds = $this->getLatestAnalysisIds();
        
        if ($latestIds->isNotEmpty()) {
            $analyses = AiAnalysis::with(['eyeImage.patient', 'consultation.patient', 'medecinValidateur'])
                ->whereIn('id', $latestIds)
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        } else {
            $analyses = AiAnalysis::with(['eyeImage.patient', 'consultation.patient', 'medecinValidateur'])
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        }

        // Statistiques pour le filtre - UNIQUEMENT les dernières analyses
        $latestIds = $this->getLatestAnalysisIds();
        
        if ($latestIds->isNotEmpty()) {
            $stats = [
                'total' => $latestIds->count(),
                'pending' => AiAnalysis::whereIn('id', $latestIds)->whereNull('valide_par_medecin')->count(),
                'validated' => AiAnalysis::whereIn('id', $latestIds)->whereNotNull('valide_par_medecin')->count(),
                'urgent' => AiAnalysis::whereIn('id', $latestIds)
                    ->whereIn('grade_retinopathie', ['R3', 'R4'])
                    ->whereNull('valide_par_medecin')
                    ->count()
            ];
        } else {
            $stats = [
                'total' => AiAnalysis::count(),
                'pending' => AiAnalysis::whereNull('valide_par_medecin')->count(),
                'validated' => AiAnalysis::whereNotNull('valide_par_medecin')->count(),
                'urgent' => AiAnalysis::whereIn('grade_retinopathie', ['R3', 'R4'])
                    ->whereNull('valide_par_medecin')
                    ->count()
            ];
        }

        // Distribution par grade - UNIQUEMENT les dernières analyses
        $distribution = $this->getUniqueDistribution();

        return view('admin.analyses.index', compact('analyses', 'stats', 'distribution'));
    }

    /**
     * Afficher la page de nouveau diagnostic
     */
    public function newDiagnostic()
    {
        // Récupérer tous les patients pour la sélection
        $patients = Patient::orderBy('nom')->orderBy('prenom')->get();
        
        // Récupérer les images récentes non analysées
        $pendingImages = EyeImage::whereNull('analyse_ia')
            ->with('patient')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('patient.analyse.new-diagnostic', compact('patients', 'pendingImages'));
    }

    /**
     * Afficher les détails d'une analyse
     */
    public function showAnalysis($id)
    {
        $analysis = AiAnalysis::with([
            'eyeImage', 
            'consultation.patient', 
            'consultation.medecin', 
            'medecinValidateur'
        ])->findOrFail($id);

        // Récupérer les analyses similaires pour comparaison
        $similarAnalyses = AiAnalysis::where('grade_retinopathie', $analysis->grade_retinopathie)
            ->where('id', '!=', $analysis->id)
            ->with(['eyeImage.patient', 'consultation.patient'])
            ->limit(5)
            ->get();

        return view('admin.analyses.show', compact('analysis', 'similarAnalyses'));
    }

    /**
     * Valider une analyse
     */
    public function validateAnalysis(Request $request, $id)
    {
        $request->validate([
            'validation_commentaire' => 'nullable|string|max:1000',
            'grade_confirme' => 'nullable|string|in:R0,R1,R2,R3,R4'
        ]);

        $analysis = AiAnalysis::findOrFail($id);
        
        $analysis->valide_par_medecin = Auth::id();
        $analysis->date_validation = now();
        
        if ($request->has('validation_commentaire')) {
            $analysis->commentaire_medecin = $request->validation_commentaire;
        }
        
        if ($request->has('grade_confirme')) {
            $analysis->grade_corrige = $request->grade_confirme;
            $analysis->validation_medecin = 'corrige';
        } else {
            $analysis->validation_medecin = 'confirme';
        }
        
        $analysis->save();

        return redirect()->back()->with('success', 'Analyse validée avec succès.');
    }

    /**
     * Afficher la page des rapports
     */
    public function reports()
    {
        $rapports = Consultation::with(['patient', 'medecin'])
            ->where('status', 'terminee')
            ->orderBy('date_consultation', 'desc')
            ->paginate(15);

        $stats = [
            'total_consultations' => Consultation::count(),
            'completed' => Consultation::where('status', 'terminee')->count(),
            'pending' => Consultation::where('status', 'en_attente')->count(),
            'cancelled' => Consultation::where('status', 'annulee')->count(),
        ];

        // Nombre d'analyses UNIQUES
        $analysesCount = $this->getUniqueAnalysesCount();
        $patientsCount = Patient::count();
        $thisMonthCount = Consultation::whereMonth('date_consultation', now()->month)
            ->whereYear('date_consultation', now()->year)
            ->count();

        return view('rapport.rapports', compact(
            'rapports', 
            'stats', 
            'analysesCount', 
            'patientsCount', 
            'thisMonthCount'
        ));
    }

    /**
     * Générer un rapport
     */
    public function generateReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'report_type' => 'required|in:analyses,patients,consultations',
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $reportType = $request->report_type;

        switch ($reportType) {
            case 'analyses':
                // Récupérer UNIQUEMENT les dernières analyses
                $latestIds = $this->getLatestAnalysisIds();
                
                if ($latestIds->isNotEmpty()) {
                    $data = AiAnalysis::with(['eyeImage.patient', 'consultation.patient'])
                        ->whereIn('id', $latestIds)
                        ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
                        ->get();
                } else {
                    $data = AiAnalysis::with(['eyeImage.patient', 'consultation.patient'])
                        ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
                        ->get();
                }
                $title = 'Rapport des analyses (uniques par œil)';
                break;
            
            case 'patients':
                $data = Patient::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
                    ->get();
                $title = 'Rapport des patients';
                break;
            
            case 'consultations':
                $data = Consultation::with(['patient', 'medecin'])
                    ->whereBetween('date_consultation', [$startDate, $endDate])
                    ->get();
                $title = 'Rapport des consultations';
                break;
            
            default:
                return back()->with('error', 'Type de rapport invalide.');
        }

        // Retourner la vue du rapport
        return view('admin.reports.generate', compact(
            'data', 
            'title', 
            'startDate', 
            'endDate', 
            'reportType'
        ));
    }

    /**
     * Exporter les statistiques en JSON (pour API)
     */
    public function exportStats()
    {
        $distribution = $this->getUniqueDistribution();
        $latestIds = $this->getLatestAnalysisIds();
        
        $monthlyTrend = collect();
        if ($latestIds->isNotEmpty()) {
            $monthlyTrend = AiAnalysis::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
                ->whereIn('id', $latestIds)
                ->where('created_at', '>=', now()->subMonths(6))
                ->groupBy('month')
                ->orderBy('month')
                ->get();
        } else {
            $monthlyTrend = AiAnalysis::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
                ->where('created_at', '>=', now()->subMonths(6))
                ->groupBy('month')
                ->orderBy('month')
                ->get();
        }
        
        $stats = [
            'total_patients' => Patient::count(),
            'total_analyses' => $this->getUniqueAnalysesCount(),
            'distribution' => $distribution,
            'monthly_trend' => $monthlyTrend,
            'generated_at' => now()->toISOString()
        ];

        return response()->json($stats);
    }
}