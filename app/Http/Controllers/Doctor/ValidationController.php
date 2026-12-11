<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\AiAnalysis;
use Illuminate\Http\Request;

class ValidationController extends Controller
{
    public function index()
    {
        $analyses = AiAnalysis::with(['eyeImage', 'consultation.patient', 'medecinValidateur'])
            ->where('validation_medecin', null)
            ->orWhere('validation_medecin', 'corrige')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('doctor.validation.index', compact('analyses'));
    }

    public function review(AiAnalysis $analysis)
    {
        $analysis->load(['eyeImage', 'consultation.patient', 'eyeImage.consultation']);
        
        return view('doctor.validation.review', compact('analysis'));
    }

    public function validateAnalysis(Request $request, AiAnalysis $analysis)
    {
        $request->validate([
            'validation_medecin' => 'required|in:confirme,corrige,rejete',
            'grade_corrige' => 'required_if:validation_medecin,corrige|in:R0,R1,R2,R3,R4',
            'commentaire_medecin' => 'nullable|string|max:1000'
        ]);

        $analysis->update([
            'valide_par_medecin' => auth()->id(),
            'validation_medecin' => $request->validation_medecin,
            'grade_corrige' => $request->grade_corrige,
            'commentaire_medecin' => $request->commentaire_medecin,
            'date_validation' => now()
        ]);

        // Mettre à jour le statut de l'image
        if ($analysis->eyeImage) {
            $analysis->eyeImage->update([
                'status_analyse' => 'terminee'
            ]);
        }

        return redirect()->route('doctor.validation.index')
            ->with('success', 'Analyse validée avec succès.');
    }

    public function validatedAnalyses()
    {
        $analyses = AiAnalysis::with(['eyeImage', 'consultation.patient', 'medecinValidateur'])
            ->whereNotNull('validation_medecin')
            ->orderBy('date_validation', 'desc')
            ->paginate(15);

        return view('doctor.validation.validated', compact('analyses'));
    }

    public function statistics()
    {
        $stats = [
            'total_analyses' => AiAnalysis::count(),
            'pending_validation' => AiAnalysis::whereNull('validation_medecin')->count(),
            'confirmed' => AiAnalysis::where('validation_medecin', 'confirme')->count(),
            'corrected' => AiAnalysis::where('validation_medecin', 'corrige')->count(),
            'rejected' => AiAnalysis::where('validation_medecin', 'rejete')->count(),
        ];

        $grade_distribution = AiAnalysis::select('grade_retinopathie')
            ->selectRaw('count(*) as count')
            ->groupBy('grade_retinopathie')
            ->get()
            ->pluck('count', 'grade_retinopathie');

        return view('doctor.validation.statistics', compact('stats', 'grade_distribution'));
    }
}