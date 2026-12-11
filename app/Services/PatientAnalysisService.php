<?php
// app/Services/PatientAnalysisService.php

namespace App\Services;

use App\Models\Patient;
use App\Models\AiAnalysis;
use App\Models\Consultation;
use App\Models\EyeImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PatientAnalysisService
{
    /**
     * Récupérer toutes les analyses d'un patient (une par œil)
     */
    public function getPatientAnalyses($patientId)
    {
        $patient = Patient::findOrFail($patientId);
        
        // Récupérer les analyses UNIQUES (une par œil)
        $analyses = $this->getUniqueAnalysesForPatient($patientId);
        
        // Séparer par œil
        $rightEye = $analyses->where('oeil', 'droit')->first();
        $leftEye = $analyses->where('oeil', 'gauche')->first();
        
        // Récupérer la consultation la plus récente
        $consultation = Consultation::where('patient_id', $patientId)
            ->latest()
            ->first();
        
        return [
            'patient' => $patient,
            'analyses' => $analyses,
            'right_eye' => $rightEye,
            'left_eye' => $leftEye,
            'has_right_eye' => !is_null($rightEye),
            'has_left_eye' => !is_null($leftEye),
            'total_analyses' => $analyses->count(),
            'consultation' => $consultation,
            'status' => $this->determineStatus($rightEye, $leftEye),
            'max_grade' => $this->getMaxGrade($rightEye, $leftEye)
        ];
    }

    /**
     * Récupérer les analyses UNIQUES pour un patient (une par œil)
     */
    private function getUniqueAnalysesForPatient($patientId)
    {
        $hasOeilColumn = Schema::hasColumn('ai_analyses', 'oeil');
        
        if ($hasOeilColumn) {
            $latestIds = DB::table('ai_analyses as a1')
                ->select(DB::raw('MAX(a1.id) as id'))
                ->join('eye_images', 'a1.eye_image_id', '=', 'eye_images.id')
                ->where('eye_images.patient_id', $patientId)
                ->groupBy('a1.oeil')
                ->pluck('id');
        } else {
            $latestIds = DB::table('ai_analyses as a1')
                ->select(DB::raw('MAX(a1.id) as id'))
                ->join('eye_images', 'a1.eye_image_id', '=', 'eye_images.id')
                ->where('eye_images.patient_id', $patientId)
                ->groupBy('eye_images.id')
                ->pluck('id');
        }
        
        if ($latestIds->isEmpty()) {
            return collect();
        }
        
        return AiAnalysis::with(['eyeImage', 'medecinValidateur', 'consultation'])
            ->whereIn('id', $latestIds)
            ->get()
            ->map(function($analysis) {
                $oeil = $analysis->oeil ?? 'OD';
                $oeilLabel = $oeil === 'OD' ? 'droit' : 'gauche';
                
                return [
                    'id' => $analysis->id,
                    'oeil' => $oeilLabel,
                    'oeil_code' => $oeil,
                    'grade_retinopathie' => $analysis->grade_retinopathie ?? 'R0',
                    'grade_label' => $this->getGradeLabel($analysis->grade_retinopathie ?? 'R0'),
                    'score_confiance' => $analysis->confiance_prediction ? round($analysis->confiance_prediction * 100) : 0,
                    'valide_par_medecin' => $analysis->valide_par_medecin ?? null,
                    'validation_medecin' => $analysis->validation_medecin ?? null,
                    'date_analyse' => $analysis->created_at,
                    'medecin_validateur' => $analysis->medecinValidateur,
                    'consultation_id' => $analysis->consultation_id,
                    'presence_microanevrismes' => $analysis->presence_microanevrismes ?? false,
                    'presence_hemorragies' => $analysis->presence_hemorragies ?? false,
                    'presence_exsudats' => $analysis->presence_exsudats ?? false,
                    'presence_neovascularisation' => $analysis->presence_neovascularisation ?? false,
                    'presence_macular_edema' => $analysis->presence_macular_edema ?? false,
                    'probabilites' => [
                        'normale' => $analysis->probabilite_normale ?? 0,
                        'legere' => $analysis->probabilite_legere ?? 0,
                        'moderee' => $analysis->probabilite_moderee ?? 0,
                        'severe' => $analysis->probabilite_severe ?? 0,
                        'proliferante' => $analysis->probabilite_proliferante ?? 0,
                    ],
                    'localisation_lesions' => $analysis->localisation_lesions ?? [],
                    'temps_traitement_ms' => $analysis->temps_traitement_ms ?? 0,
                    'model_version' => $analysis->model_version ?? 'N/A',
                ];
            });
    }

    /**
     * Obtenir le libellé du grade
     */
    private function getGradeLabel($grade)
    {
        $labels = [
            'R0' => 'Normal',
            'R1' => 'Légère rétinopathie',
            'R2' => 'Rétinopathie modérée',
            'R3' => 'Rétinopathie sévère',
            'R4' => 'Rétinopathie proliférante'
        ];
        return $labels[$grade] ?? $grade;
    }

    /**
     * Déterminer le statut du patient
     */
    private function determineStatus($rightEye, $leftEye)
    {
        $hasRight = !is_null($rightEye);
        $hasLeft = !is_null($leftEye);
        
        if (!$hasRight && !$hasLeft) {
            return 'aucune_analyse';
        }
        
        $rightValidated = $hasRight && !is_null($rightEye['valide_par_medecin']);
        $leftValidated = $hasLeft && !is_null($leftEye['valide_par_medecin']);
        
        if ($hasRight && $hasLeft && $rightValidated && $leftValidated) {
            return 'complet';
        }
        
        if ($rightValidated || $leftValidated) {
            return 'partiel';
        }
        
        return 'en_attente';
    }

    /**
     * Obtenir le grade maximum
     */
    private function getMaxGrade($rightEye, $leftEye)
    {
        $grades = [];
        if ($rightEye) $grades[] = $rightEye['grade_retinopathie'] ?? 'R0';
        if ($leftEye) $grades[] = $leftEye['grade_retinopathie'] ?? 'R0';
        
        if (empty($grades)) return 'R0';
        
        $gradeOrder = ['R0' => 0, 'R1' => 1, 'R2' => 2, 'R3' => 3, 'R4' => 4];
        $max = 'R0';
        $maxValue = 0;
        
        foreach ($grades as $grade) {
            if (isset($gradeOrder[$grade]) && $gradeOrder[$grade] > $maxValue) {
                $maxValue = $gradeOrder[$grade];
                $max = $grade;
            }
        }
        
        return $max;
    }

    /**
     * Générer un résumé des analyses
     */
    public function generateSummary($patientData)
    {
        $summary = [];
        
        if ($patientData['has_right_eye']) {
            $right = $patientData['right_eye'];
            $summary[] = "Œil Droit: Grade {$right['grade_retinopathie']} ({$right['grade_label']}) - Confiance: {$right['score_confiance']}%";
        }
        
        if ($patientData['has_left_eye']) {
            $left = $patientData['left_eye'];
            $summary[] = "Œil Gauche: Grade {$left['grade_retinopathie']} ({$left['grade_label']}) - Confiance: {$left['score_confiance']}%";
        }
        
        if (empty($summary)) {
            $summary[] = "Aucune analyse effectuée";
        }
        
        return implode("\n", $summary);
    }

    /**
     * Générer des recommandations basées sur les analyses
     */
    public function generateRecommendations($patientData)
    {
        $recommendations = [];
        $maxGrade = $patientData['max_grade'];
        
        switch ($maxGrade) {
            case 'R0':
                $recommendations[] = "Examen de contrôle dans 1 an";
                $recommendations[] = "Maintenir un bon contrôle glycémique";
                break;
            case 'R1':
                $recommendations[] = "Contrôle dans 6 mois";
                $recommendations[] = "Renforcer le contrôle glycémique";
                $recommendations[] = "Consultation diététique recommandée";
                break;
            case 'R2':
                $recommendations[] = "Consultation ophtalmologique dans 3 mois";
                $recommendations[] = "Optimisation du traitement du diabète";
                $recommendations[] = "Contrôle de la pression artérielle";
                break;
            case 'R3':
                $recommendations[] = "Consultation URGENTE en ophtalmologie";
                $recommendations[] = "Laser photocoagulation à envisager";
                $recommendations[] = "Traitement intensif du diabète";
                break;
            case 'R4':
                $recommendations[] = "URGENCE OPHTALMOLOGIQUE IMMÉDIATE";
                $recommendations[] = "Traitement par anti-VEGF à envisager";
                $recommendations[] = "Hospitalisation à envisager";
                break;
        }
        
        // Recommandations générales
        $recommendations[] = "Contrôle régulier de la glycémie";
        $recommendations[] = "Suivi de la pression artérielle";
        $recommendations[] = "Alimentation équilibrée et exercice physique";
        
        return $recommendations;
    }
}