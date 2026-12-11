<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnalysisResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'image_id',
        'severity_level',
        'confidence_score',
        'model_version',
        'processing_time_ms',
        'microaneurysms_count',
        'hemorrhages_count',
        'hard_exudates_present',
        'soft_exudates_present',
        'neovascularization_present',
        'macular_edema',
        'posterior_pole_involved',
        'mid_periphery_involved',
        'far_periphery_involved',
        'macular_involvement',
        'detailed_findings_json',
        'heatmap_path',
        'segmentation_mask_path',
        'validated_by_doctor',
        'doctor_validation_date',
        'doctor_notes',
        'doctor_severity_override'
    ];

    protected $casts = [
        'hard_exudates_present' => 'boolean',
        'soft_exudates_present' => 'boolean',
        'neovascularization_present' => 'boolean',
        'macular_edema' => 'boolean',
        'posterior_pole_involved' => 'boolean',
        'mid_periphery_involved' => 'boolean',
        'far_periphery_involved' => 'boolean',
        'macular_involvement' => 'boolean',
        'detailed_findings_json' => 'array',
        'doctor_validation_date' => 'datetime'
    ];

    // Relations
    public function image()
    {
        // Note: Dans votre SQL, il y a une référence à retina_images
        // Vous devrez ajuster cela selon votre structure
        return $this->belongsTo(EyeImage::class, 'image_id');
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'validated_by_doctor');
    }
}