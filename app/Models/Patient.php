<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'code_patient',
        'nom',
        'prenom',
        'date_naissance',
        'sexe',
        'telephone',
        'email',
        'adresse',
        'ville',
        'region',
        'pays',
        'numero_cni',
        'type_diabete',
        'date_diagnostic',
        'duree_diabete_annees',
        'hba1c_dernier',
        'date_hba1c',
        'hypertension',
        'dyslipidemie',
        'obesite',
        'tabagisme',
        'antecedents_familiaux',
        'medecin_traitant',
        'telephone_medecin',
        'mutuelle',
        'numero_mutuelle',
        'observations',
        'antecedents',
        'status',
        'created_by'
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_diagnostic' => 'date',
        'date_hba1c' => 'date',
        'hypertension' => 'boolean',
        'dyslipidemie' => 'boolean',
        'obesite' => 'boolean',
        'tabagisme' => 'boolean',
        'antecedents_familiaux' => 'boolean',
        'hba1c_dernier' => 'decimal:2'
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function eyeImages()
    {
        return $this->hasMany(EyeImage::class);
    }

    public function rapports()
    {
        return $this->hasMany(Rapport::class);
    }

    /**
     * Récupérer toutes les analyses du patient à travers ses images oculaires
     */
    public function analyses()
    {
        return $this->hasManyThrough(
            AiAnalysis::class,
            EyeImage::class,
            'patient_id', // Clé étrangère sur eye_images
            'eye_image_id', // Clé étrangère sur ai_analyses
            'id', // Clé locale sur patients
            'id' // Clé locale sur eye_images
        );
    }

    /**
     * Récupérer les dernières analyses du patient (une par œil)
     */
    public function latestAnalyses()
    {
        return $this->analyses()->latest()->groupBy('eye_image_id');
    }

    /**
     * Récupérer le dernier rapport du patient
     */
    public function latestRapport()
    {
        return $this->hasOne(Rapport::class)->latest();
    }

    /**
     * Récupérer la dernière consultation du patient
     */
    public function latestConsultation()
    {
        return $this->hasOne(Consultation::class)->latest();
    }

    // Accessors
    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getAgeCalculAttribute()
    {
        return $this->date_naissance ? now()->diffInYears($this->date_naissance) : null;
    }

    public function getAgeAttribute()
    {
        if (!$this->date_naissance) {
            return null;
        }
        
        $age = now()->diffInYears($this->date_naissance);
        
        if ($age < 0) {
            $age = abs($age);
        }
        
        return (int) $age;
    }

    /**
     * Calculer le grade maximal de rétinopathie du patient
     */
    public function getMaxGradeRetinopathieAttribute()
    {
        $grades = $this->analyses()
            ->whereNotNull('grade_retinopathie')
            ->pluck('grade_retinopathie')
            ->toArray();
        
        if (empty($grades)) {
            return null;
        }
        
        $gradeOrder = ['R0', 'R1', 'R2', 'R3', 'R4'];
        $maxGrade = 'R0';
        
        foreach ($grades as $grade) {
            if (in_array($grade, $gradeOrder) && array_search($grade, $gradeOrder) > array_search($maxGrade, $gradeOrder)) {
                $maxGrade = $grade;
            }
        }
        
        return $maxGrade;
    }

    /**
     * Vérifier si le patient a des analyses urgentes (R3 ou R4)
     */
    public function getHasUrgentAnalysesAttribute()
    {
        return $this->analyses()
            ->whereIn('grade_retinopathie', ['R3', 'R4'])
            ->whereNull('valide_par_medecin')
            ->exists();
    }

    /**
     * Compter le nombre total d'analyses du patient
     */
    public function getTotalAnalysesCountAttribute()
    {
        return $this->analyses()->count();
    }

    /**
     * Compter le nombre de rapports du patient
     */
    public function getTotalRapportsCountAttribute()
    {
        return $this->rapports()->count();
    }

    /**
     * Compter le nombre de consultations du patient
     */
    public function getTotalConsultationsCountAttribute()
    {
        return $this->consultations()->count();
    }

    // Calcul automatique de la durée du diabète
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($patient) {
            if ($patient->date_diagnostic) {
                $dateDiagnostic = \Carbon\Carbon::parse($patient->date_diagnostic);
                $patient->duree_diabete_annees = now()->diffInYears($dateDiagnostic);
            }
            
            // Valeur par défaut pour status
            if (!isset($patient->status)) {
                $patient->status = 'actif';
            }

            // Génération automatique du code patient si non défini
            if (empty($patient->code_patient)) {
                $patient->code_patient = 'PAT-' . strtoupper(uniqid());
            }
        });

        static::updating(function ($patient) {
            if ($patient->isDirty('date_diagnostic') && $patient->date_diagnostic) {
                $dateDiagnostic = \Carbon\Carbon::parse($patient->date_diagnostic);
                $patient->duree_diabete_annees = now()->diffInYears($dateDiagnostic);
            }
        });
    }

    // Scopes
    public function scopeByRegion($query, $region)
    {
        return $query->where('region', $region);
    }

    public function scopeByDiabeteType($query, $type)
    {
        return $query->where('type_diabete', $type);
    }

    public function scopeWithHypertension($query)
    {
        return $query->where('hypertension', true);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeWithUrgentAnalyses($query)
    {
        return $query->whereHas('analyses', function($q) {
            $q->whereIn('grade_retinopathie', ['R3', 'R4'])
              ->whereNull('valide_par_medecin');
        });
    }

    public function scopeWithAnalyses($query)
    {
        return $query->has('analyses');
    }

    public function scopeWithoutAnalyses($query)
    {
        return $query->doesntHave('analyses');
    }

    public function scopeWithRapports($query)
    {
        return $query->has('rapports');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('nom', 'like', "%{$search}%")
              ->orWhere('prenom', 'like', "%{$search}%")
              ->orWhere('code_patient', 'like', "%{$search}%")
              ->orWhere('telephone', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('numero_cni', 'like', "%{$search}%");
        });
    }

    /**
     * Scope pour filtrer les patients avec un grade spécifique
     */
    public function scopeWithGrade($query, $grade)
    {
        return $query->whereHas('analyses', function($q) use ($grade) {
            $q->where('grade_retinopathie', $grade);
        });
    }

    /**
     * Scope pour filtrer les patients avec une analyse récente
     */
    public function scopeWithRecentAnalyses($query, $days = 30)
    {
        return $query->whereHas('analyses', function($q) use ($days) {
            $q->where('created_at', '>=', now()->subDays($days));
        });
    }
}