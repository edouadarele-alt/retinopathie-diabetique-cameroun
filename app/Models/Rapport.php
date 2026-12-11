<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rapport extends Model
{
    use HasFactory;
    // Supprimer SoftDeletes

    protected $table = 'rapports';

    protected $fillable = [
        'patient_id',
        'consultation_id',
        'medecin_id',
        'user_id',
        'analysis_id',
        'titre',
        'type',
        'contenu',
        'resume_diagnostic',
        'recommandations',
        'plan_traitement',
        'grade_od',
        'grade_og',
        'confiance_od',
        'confiance_og',
        'lesions_od',
        'lesions_og',
        'niveau_urgence',
        'prochaine_consultation_recommandee',
        'referé_specialiste',
        'specialiste_referent',
        'statut',
        'chemin_rapport_pdf'
    ];

    protected $casts = [
        'lesions_od' => 'array',
        'lesions_og' => 'array',
        'confiance_od' => 'float',
        'confiance_og' => 'float',
        'prochaine_consultation_recommandee' => 'date',
        'contenu' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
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

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    /**
     * Relation directe avec une seule analyse
     */
    public function analysis()
    {
        return $this->belongsTo(AiAnalysis::class, 'analysis_id');
    }

    /**
     * Récupérer les analyses (pour compatibilité)
     * Cette méthode retourne une collection avec l'analyse unique
     */
    public function analyses()
    {
        // Si le rapport a un analysis_id, retourner une collection avec cette analyse
        if ($this->analysis_id) {
            return AiAnalysis::where('id', $this->analysis_id)->get();
        }
        return collect();
    }

    /**
     * Compter le nombre d'analyses associées
     */
    public function getAnalysesCountAttribute()
    {
        if ($this->analysis_id) {
            return 1;
        }
        
        // Vérifier dans le contenu JSON
        if ($this->contenu && isset($this->contenu['analyses_ids'])) {
            return count($this->contenu['analyses_ids']);
        }
        
        return 0;
    }

    /**
     * Vérifier si le rapport a des analyses
     */
    public function getHasAnalysesAttribute()
    {
        return $this->analyses_count > 0;
    }

    // Méthodes utilitaires
    public function getGradeCompletAttribute()
    {
        $grades = [];
        if ($this->grade_od) $grades[] = "OD: {$this->grade_od}";
        if ($this->grade_og) $grades[] = "OG: {$this->grade_og}";
        return implode(' | ', $grades);
    }

    public function getNiveauUrgenceLabelAttribute()
    {
        $map = [
            'routine' => 'Routine',
            'surveillance' => 'Surveillance',
            'urgent' => 'Urgent',
            'tres_urgent' => 'Très urgent'
        ];
        return isset($map[$this->niveau_urgence]) ? $map[$this->niveau_urgence] : 'Routine';
    }

    public function getNiveauUrgenceColorAttribute()
    {
        $map = [
            'routine' => 'success',
            'surveillance' => 'info',
            'urgent' => 'warning',
            'tres_urgent' => 'danger'
        ];
        return isset($map[$this->niveau_urgence]) ? $map[$this->niveau_urgence] : 'secondary';
    }

    public function getStatutLabelAttribute()
    {
        $map = [
            'brouillon' => 'Brouillon',
            'finalise' => 'Finalisé',
            'valide' => 'Validé',
            'archive' => 'Archivé'
        ];
        return isset($map[$this->statut]) ? $map[$this->statut] : 'Brouillon';
    }

    public function getStatutColorAttribute()
    {
        $map = [
            'brouillon' => 'secondary',
            'finalise' => 'info',
            'valide' => 'success',
            'archive' => 'dark'
        ];
        return isset($map[$this->statut]) ? $map[$this->statut] : 'secondary';
    }

    /**
     * Récupérer les recommandations sous forme de tableau
     */
    public function getRecommandationsArrayAttribute()
    {
        if (is_string($this->recommandations)) {
            return explode("\n", $this->recommandations);
        }
        return (array) $this->recommandations;
    }

    /**
     * Récupérer le plan de traitement sous forme de tableau
     */
    public function getPlanTraitementArrayAttribute()
    {
        if (is_string($this->plan_traitement)) {
            return explode("\n", $this->plan_traitement);
        }
        return (array) $this->plan_traitement;
    }

    // Scopes
    public function scopeByStatut($query, $statut)
    {
        return $query->where('statut', $statut);
    }

    public function scopeByPatient($query, $patientId)
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeByMedecin($query, $medecinId)
    {
        return $query->where('medecin_id', $medecinId);
    }

    public function scopeByNiveauUrgence($query, $niveau)
    {
        return $query->where('niveau_urgence', $niveau);
    }

    public function scopeUrgent($query)
    {
        return $query->whereIn('niveau_urgence', ['urgent', 'tres_urgent']);
    }

    public function scopeAvecAnalyses($query)
    {
        return $query->whereNotNull('analysis_id');
    }

    public function scopeSansAnalyses($query)
    {
        return $query->whereNull('analysis_id');
    }

    public function scopeValides($query)
    {
        return $query->where('statut', 'valide');
    }

    public function scopeFinalises($query)
    {
        return $query->whereIn('statut', ['finalise', 'valide']);
    }

    /**
     * Boot du modèle
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($rapport) {
            if (empty($rapport->titre)) {
                $rapport->titre = 'Rapport du ' . now()->format('d/m/Y');
            }

            if (empty($rapport->statut)) {
                $rapport->statut = 'brouillon';
            }

            if (empty($rapport->niveau_urgence)) {
                $rapport->niveau_urgence = 'routine';
            }
        });
    }
}