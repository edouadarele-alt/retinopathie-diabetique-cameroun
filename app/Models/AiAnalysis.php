<?php
// app/Models/AiAnalysis.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiAnalysis extends Model
{
    use HasFactory;

    protected $fillable = [
        'eye_image_id',
        'consultation_id',
        'oeil', // AJOUT
        'grade_retinopathie',
        'probabilite_normale',
        'probabilite_legere',
        'probabilite_moderee',
        'probabilite_severe',
        'probabilite_proliferante',
        'confiance_prediction',
        'presence_microanevrismes',
        'presence_hemorragies',
        'presence_exsudats',
        'presence_neovascularisation',
        'presence_macular_edema',
        'localisation_lesions',
        'temps_traitement_ms',
        'model_version',
        'valide_par_medecin',
        'validation_medecin',
        'grade_corrige',
        'commentaire_medecin',
        'date_validation'
    ];

    protected $casts = [
        'probabilite_normale' => 'decimal:4',
        'probabilite_legere' => 'decimal:4',
        'probabilite_moderee' => 'decimal:4',
        'probabilite_severe' => 'decimal:4',
        'probabilite_proliferante' => 'decimal:4',
        'confiance_prediction' => 'decimal:4',
        'presence_microanevrismes' => 'boolean',
        'presence_hemorragies' => 'boolean',
        'presence_exsudats' => 'boolean',
        'presence_neovascularisation' => 'boolean',
        'presence_macular_edema' => 'boolean',
        'localisation_lesions' => 'array',
        'date_validation' => 'datetime'
    ];

    // Relations
    public function eyeImage()
    {
        return $this->belongsTo(EyeImage::class);
    }

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function medecinValidateur()
    {
        return $this->belongsTo(User::class, 'valide_par_medecin');
    }

    // Accesseurs
    public function getOeilLabelAttribute()
    {
        return $this->oeil === 'OD' ? 'Œil Droit' : 'Œil Gauche';
    }

    public function getGradeLabelAttribute()
    {
        $grades = [
            'R0' => 'Normal',
            'R1' => 'Légère',
            'R2' => 'Modérée',
            'R3' => 'Sévère',
            'R4' => 'Proliférante'
        ];
        
        return $grades[$this->grade_retinopathie] ?? $this->grade_retinopathie;
    }

    public function getGradeCssClassAttribute()
    {
        $classes = [
            'R0' => 'bg-green-100 text-green-800',
            'R1' => 'bg-blue-100 text-blue-800',
            'R2' => 'bg-yellow-100 text-yellow-800',
            'R3' => 'bg-orange-100 text-orange-800',
            'R4' => 'bg-red-100 text-red-800'
        ];
        
        return $classes[$this->grade_retinopathie] ?? 'bg-gray-100 text-gray-800';
    }

    // Scopes
    public function scopeRightEye($query)
    {
        return $query->where('oeil', 'OD');
    }

    public function scopeLeftEye($query)
    {
        return $query->where('oeil', 'OG');
    }

    public function scopePending($query)
    {
        return $query->whereNull('valide_par_medecin');
    }

    public function scopeValidated($query)
    {
        return $query->whereNotNull('valide_par_medecin');
    }

    public function scopeByPatient($query, $patientId)
    {
        return $query->whereHas('eyeImage', function($q) use ($patientId) {
            $q->where('patient_id', $patientId);
        });
    }
}