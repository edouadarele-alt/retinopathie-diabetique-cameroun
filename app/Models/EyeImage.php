<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EyeImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id',  // Gardez ce champ mais il devra être nullable dans la migration
        'patient_id',
        'oeil',
        'chemin_fichier',
        'nom_fichier_original',
        'taille_fichier',
        'type_mime',
        'resolution_largeur',
        'resolution_hauteur',
        'appareil_capture',
        'date_capture',
        'qualite_image',
        'status_analyse',
        'created_by',
        'observations'  // AJOUTEZ CE CHAMP car vous l'utilisez dans le contrôleur
    ];

    protected $casts = [
        'date_capture' => 'datetime',
        'taille_fichier' => 'integer',
        'resolution_largeur' => 'integer',
        'resolution_hauteur' => 'integer'
    ];

    // Valeurs par défaut pour certains attributs
    protected $attributes = [
        'qualite_image' => 'bonne',
        'status_analyse' => 'en_attente',
        'appareil_capture' => 'système_IA',
        'oeil' => 'OD',
    ];

    // Relations
    public function consultation()
    {
        return $this->belongsTo(Consultation::class, 'consultation_id');
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function aiAnalyses()
    {
        return $this->hasMany(AiAnalysis::class, 'eye_image_id');
    }

    // Méthodes d'accès
    public function getOeilCompletAttribute()
    {
        $oeils = [
            'OD' => 'Œil droit',
            'OG' => 'Œil gauche', 
            'OU' => 'Les deux yeux'
        ];
        
        return $oeils[$this->oeil] ?? $this->oeil;
    }

    public function getQualiteLabelAttribute()
    {
        $qualites = [
            'excellente' => 'Excellente',
            'bonne' => 'Bonne',
            'moyenne' => 'Moyenne',
            'mauvaise' => 'Mauvaise'
        ];
        
        return $qualites[$this->qualite_image] ?? $this->qualite_image;
    }

    public function getStatusLabelAttribute()
    {
        $status = [
            'en_attente' => 'En attente',
            'en_cours' => 'En cours',
            'terminee' => 'Terminée',
            'echec' => 'Échec'
        ];
        
        return $status[$this->status_analyse] ?? $this->status_analyse;
    }

    // Scopes
    public function scopeByOeil($query, $oeil)
    {
        return $query->where('oeil', $oeil);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status_analyse', $status);
    }

    public function scopePendingAnalysis($query)
    {
        return $query->where('status_analyse', 'en_attente');
    }

    public function scopeCompletedAnalysis($query)
    {
        return $query->where('status_analyse', 'terminee');
    }

    public function scopeFailedAnalysis($query)
    {
        return $query->where('status_analyse', 'echec');
    }

    public function scopeByPatient($query, $patientId)
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Méthodes utilitaires
    public function getImageUrlAttribute()
    {
        if ($this->chemin_fichier && Storage::disk('public')->exists($this->chemin_fichier)) {
            return Storage::disk('public')->url($this->chemin_fichier);
        }
        
        return null;
    }

    public function hasAiAnalysis()
    {
        return $this->aiAnalyses()->exists();
    }

    public function latestAiAnalysis()
    {
        return $this->aiAnalyses()->latest()->first();
    }

    public function getResolutionAttribute()
    {
        if ($this->resolution_largeur && $this->resolution_hauteur) {
            return "{$this->resolution_largeur}×{$this->resolution_hauteur}";
        }
        
        return 'Non disponible';
    }

    public function getFileSizeFormattedAttribute()
    {
        if (!$this->taille_fichier) {
            return 'Non disponible';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->taille_fichier;
        $unitIndex = 0;

        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }

        return round($size, 2) . ' ' . $units[$unitIndex];
    }

    // Validation des règles
    public static function validationRules($id = null)
    {
        return [
            'patient_id' => 'required|exists:patients,id',
            'consultation_id' => 'nullable|exists:consultations,id',
            'oeil' => 'required|in:OD,OG,OU',
            'chemin_fichier' => 'required|string|max:500',
            'nom_fichier_original' => 'nullable|string|max:255',
            'taille_fichier' => 'nullable|integer|min:0',
            'type_mime' => 'nullable|string|max:50',
            'resolution_largeur' => 'nullable|integer|min:0',
            'resolution_hauteur' => 'nullable|integer|min:0',
            'appareil_capture' => 'nullable|string|max:100',
            'date_capture' => 'nullable|date',
            'qualite_image' => 'nullable|in:excellente,bonne,moyenne,mauvaise',
            'status_analyse' => 'required|in:en_attente,en_cours,terminee,echec',
            'observations' => 'nullable|string',
            'created_by' => 'nullable|exists:users,id'
        ];
    }
}