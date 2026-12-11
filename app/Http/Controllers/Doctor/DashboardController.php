<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\AiAnalysis;
use App\Models\Consultation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Afficher le tableau de bord médecin
     */
    public function index()
    {
        $user = auth()->user();
        
        // Statistiques pour le médecin
        $stats = [
            'my_patients' => Patient::where('created_by', $user->id)->count(),
            'my_consultations' => Consultation::where('medecin_id', $user->id)->count(),
            'pending_validations' => AiAnalysis::whereNull('validation_medecin')->count(),
            'validated_today' => AiAnalysis::where('valide_par_medecin', $user->id)
                ->whereDate('date_validation', today())
                ->count(),
        ];
        
        // Consultations récentes
        $recentConsultations = Consultation::with('patient')
            ->where('medecin_id', $user->id)
            ->orderBy('date_consultation', 'desc')
            ->limit(5)
            ->get();
        
        // Analyses à valider
        $pendingAnalyses = AiAnalysis::with(['eyeImage', 'consultation.patient'])
            ->whereNull('validation_medecin')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('doctor.dashboard', compact('stats', 'recentConsultations', 'pendingAnalyses'));
    }
    
    /**
     * Afficher la liste des patients
     */
    public function patients()
    {
        $user = auth()->user();
        
        $patients = Patient::where('created_by', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('doctor.patients.index', compact('patients'));
    }
    
    /**
     * Afficher les détails d'un patient
     */
    public function showPatient($id)
    {
        $patient = Patient::with(['consultations', 'eyeImages'])
            ->findOrFail($id);
        
        return view('doctor.patients.show', compact('patient'));
    }
    
    /**
     * Afficher les consultations d'un patient
     */
    public function patientConsultations($id)
    {
        $patient = Patient::findOrFail($id);
        $consultations = $patient->consultations()
            ->orderBy('date_consultation', 'desc')
            ->paginate(10);
        
        return view('doctor.patients.consultations', compact('patient', 'consultations'));
    }
    
    /**
     * Afficher la liste des consultations
     */
    public function consultations()
    {
        $user = auth()->user();
        
        $consultations = Consultation::with('patient')
            ->where('medecin_id', $user->id)
            ->orderBy('date_consultation', 'desc')
            ->paginate(15);
        
        return view('doctor.consultations.index', compact('consultations'));
    }
    
    /**
     * Afficher les détails d'une consultation
     */
    public function showConsultation($id)
    {
        $consultation = Consultation::with(['patient', 'eyeImages', 'aiAnalyses'])
            ->findOrFail($id);
        
        return view('doctor.consultations.show', compact('consultation'));
    }
    
    /**
     * Afficher la page d'upload d'images
     */
    public function upload()
    {
        $user = auth()->user();
        
        // Récupérer les patients du médecin pour le formulaire
        $patients = Patient::where('created_by', $user->id)
            ->orderBy('nom')
            ->get();
        
        return view('doctor.upload', compact('patients'));
    }
    
    /**
     * Traiter l'upload d'images
     */
    public function processUpload(Request $request)
    {
        // Logique d'upload à implémenter
        return redirect()->route('doctor.dashboard')
            ->with('success', 'Image téléchargée avec succès.');
    }
}