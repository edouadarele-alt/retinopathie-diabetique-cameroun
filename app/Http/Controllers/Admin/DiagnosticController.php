<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class DiagnosticController extends Controller
{
    /**
     * Afficher la page de nouveau diagnostic avec la liste des patients
     */
    public function index()
    {
        // Récupérer tous les patients depuis la base de données
        $patients = Patient::orderBy('created_at', 'desc')
            ->select(
                'id', 
                'code_patient',
                'nom', 
                'prenom', 
                'date_naissance', 
                'telephone',
                'email',
                'sexe',
                'type_diabete'
            )
            ->get()
            ->map(function($patient) {
                return [
                    'id' => $patient->id,
                    'code_patient' => $patient->code_patient,
                    'nom' => $patient->nom,
                    'prenom' => $patient->prenom,
                    'nom_complet' => $patient->nom . ' ' . $patient->prenom,
                    'date_naissance' => $patient->date_naissance ? $patient->date_naissance->format('d/m/Y') : null,
                    'age' => $patient->date_naissance ? $patient->date_naissance->age : '?',
                    'telephone' => $patient->telephone,
                    'email' => $patient->email,
                    'sexe' => $patient->sexe,
                    'type_diabete' => $patient->type_diabete
                ];
            });

        return view('patient.analyse.new-diagnostic', compact('patients'));
    }

    /**
     * Traiter la sélection du patient
     */
    public function selectPatient(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id'
        ]);

        // Rediriger vers l'étape d'upload d'image
        return redirect()->route('diagnostic.image', ['patient' => $request->patient_id])
            ->with('success', 'Patient sélectionné avec succès');
    }

    /**
     * Afficher la page d'upload d'image
     */
    public function showImageUpload($patientId)
    {
        $patient = Patient::findOrFail($patientId);
        return view('patient.analyse.upload-image', compact('patient'));
    }


     
    /**
     * Afficher la liste des analyses
     */
    public function analyses(Request $request)
    {
        // Récupérer les patients avec leurs compteurs
        $patients = Patient::withCount(['eyeImages', 'consultations'])
                          ->orderBy('nom')
                          ->paginate(20);
        
        // Récupérer les analyses récentes
        $recentAnalyses = AiAnalysis::with('eyeImage.patient')
                                   ->latest()
                                   ->take(10)
                                   ->get();
        
        // Statistiques
        $totalAnalyses = AiAnalysis::count();
        $totalPatients = Patient::count();
        $patientsWithRisk = Patient::where('hba1c_dernier', '>', 8.5)
                                  ->orWhere('status', 'urgent')
                                  ->count();
        
        return view('patient.analyse.new-diagnostic', compact(
            'patients', 
            'recentAnalyses', 
            'totalAnalyses', 
            'totalPatients',
            'patientsWithRisk'
        ));
    }
}