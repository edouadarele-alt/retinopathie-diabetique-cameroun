<?php
// app/Http/Controllers/PatientMedicalRecordController.php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Services\PatientMedicalRecordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientMedicalRecordController extends Controller
{
    protected $medicalRecordService;

    public function __construct(PatientMedicalRecordService $medicalRecordService)
    {
        $this->medicalRecordService = $medicalRecordService;
    }

    /**
     * Afficher le dossier médical d'un patient
     */
    public function show($patientId)
    {
        $record = $this->medicalRecordService->getOrCreateMedicalRecord($patientId);
        
        return view('patient.medical-record', $record);
    }

    /**
     * Afficher le formulaire de création/modification de dossier
     */
    public function edit($patientId)
    {
        $record = $this->medicalRecordService->getOrCreateMedicalRecord($patientId);
        
        return view('patient.medical-record-edit', $record);
    }

    /**
     * Mettre à jour le dossier médical
     */
    public function update(Request $request, $patientId)
    {
        $request->validate([
            'resume_diagnostic' => 'nullable|string',
            'recommandations' => 'nullable|string',
            'plan_traitement' => 'nullable|string',
            'niveau_urgence' => 'nullable|string|in:normal,leger,modere,urgent,critique',
            'prochaine_consultation_recommandee' => 'nullable|date',
            'referé_specialiste' => 'nullable|boolean',
            'specialiste_referent' => 'nullable|string|max:255',
        ]);

        $rapport = $this->medicalRecordService->updateOrCreateRapport($patientId, $request->all());

        return redirect()->route('patient.medical-record', $patientId)
            ->with('success', 'Dossier médical mis à jour avec succès.');
    }

    /**
     * Exporter le dossier en PDF
     */
    public function export($patientId)
    {
        $record = $this->medicalRecordService->getOrCreateMedicalRecord($patientId);
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('patient.medical-record-pdf', $record);
        
        return $pdf->download('dossier_medical_' . $record['patient']->code_patient . '_' . date('Ymd') . '.pdf');
    }
}