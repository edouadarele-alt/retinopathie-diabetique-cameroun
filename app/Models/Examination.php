<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Examination extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'examination_code',
        'eye_type',
        'images',
        'original_images',
        'ai_analysis',
        'confidence_score',
        'status',
        'technician_notes',
        'examination_date',
        'examination_time',
        'device_info',
        'created_by'
    ];

    protected $casts = [
        'images' => 'array',
        'original_images' => 'array',
        'ai_analysis' => 'array',
        'examination_date' => 'date',
        'examination_time' => 'datetime:H:i'
    ];

    // Relations
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}