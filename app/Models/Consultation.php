<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'medecin_id',
        'date_consultation',
        'motif',
        'tension_arterielle_systolique',
        'tension_arterielle_diastolique',
        'poids',
        'taille',
        'imc',
        'vision_floue',
        'vision_double',
        'douleur_oculaire',
        'rougeur',
        'photopsies',
        'myodesopsies',
        'baisse_acuite_visuelle',
        'remarques_cliniques',
        'status'
    ];

    protected $casts = [
        'date_consultation' => 'date',
        'vision_floue' => 'boolean',
        'vision_double' => 'boolean',
        'douleur_oculaire' => 'boolean',
        'rougeur' => 'boolean',
        'photopsies' => 'boolean',
        'myodesopsies' => 'boolean',
        'baisse_acuite_visuelle' => 'boolean'
    ];

    // Relations
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function medecin()
    {
        return $this->belongsTo(User::class, 'medecin_id');
    }

    public function eyeImages()
    {
        return $this->hasMany(EyeImage::class);
    }

    public function aiAnalyses()
    {
        return $this->hasMany(AiAnalysis::class);
    }

    public function rapport()
    {
        return $this->hasOne(Rapport::class);
    }

    // Calcul automatique de l'IMC
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($consultation) {
            if ($consultation->poids && $consultation->taille && $consultation->taille > 0) {
                $tailleEnMetres = $consultation->taille / 100;
                $consultation->imc = round($consultation->poids / ($tailleEnMetres * $tailleEnMetres), 2);
            }
        });
    }
}