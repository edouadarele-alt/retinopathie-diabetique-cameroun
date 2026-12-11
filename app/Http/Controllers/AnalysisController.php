<?php
// app/Http/Controllers/AnalysisController.php

namespace App\Http\Controllers;

use App\Models\Analysis;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AnalysisController extends Controller
{
    public function store(Request $request)
    {
        try {
            // Validation des données
            $validated = $request->validate([
                'patient_id' => 'required|exists:patients,id',
                'oeil' => 'required|in:OD,OG',
                'analysis_type' => 'required|in:standard,advanced,custom',
                'observations' => 'nullable|string|max:500',
                'image' => 'required|image|mimes:jpg,jpeg,png|max:10240',
                'severity_level' => 'required|in:0,1,2,3,4',
                'confidence_score' => 'required|numeric|min:0|max:1',
                'microaneurysms_count' => 'required|integer|min:0',
                'hemorrhages_count' => 'required|integer|min:0',
                'hard_exudates_present' => 'required|boolean',
                'soft_exudates_present' => 'required|boolean',
                'neovascularization_present' => 'required|boolean',
                'recommendations' => 'nullable|string'
            ]);
            
            // Sauvegarder l'image
            $imagePath = $request->file('image')->store('analyses', 'public');
            
            // Préparer les résultats
            $results = [
                'severity_level' => $validated['severity_level'],
                'confidence_score' => $validated['confidence_score'],
                'microaneurysms_count' => $validated['microaneurysms_count'],
                'hemorrhages_count' => $validated['hemorrhages_count'],
                'hard_exudates_present' => $validated['hard_exudates_present'],
                'soft_exudates_present' => $validated['soft_exudates_present'],
                'neovascularization_present' => $validated['neovascularization_present'],
                'probabilities' => [
                    'normal' => 0.1,
                    'mild' => 0.2,
                    'moderate' => 0.5,
                    'severe' => 0.15,
                    'proliferative' => 0.05
                ],
                'recommendations' => $validated['recommendations'] ?? 'Aucune recommandation spécifique.'
            ];
            
            // Créer l'analyse dans la base de données
            $analysis = Analysis::create([
                'patient_id' => $validated['patient_id'],
                'user_id' => Auth::id(),
                'oeil' => $validated['oeil'],
                'analysis_type' => $validated['analysis_type'],
                'observations' => $validated['observations'],
                'results' => json_encode($results),
                'image_path' => $imagePath,
                'severity_level' => $validated['severity_level'],
                'confidence_score' => $validated['confidence_score'],
                'status' => 'completed',
                'analyzed_at' => Carbon::now()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Analyse sauvegardée avec succès',
                'analysis_id' => $analysis->id,
                'redirect_url' => '/analyses'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la sauvegarde: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function index(Request $request)
    {
        // Récupère la valeur choisie dans le select (10 par défaut si non spécifié)
        $perPage = $request->input('per_page', 10);

        $analyses = Analysis::with(['patient', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
            
        return view('admin.analyses.index', compact('analyses'));
    }
}