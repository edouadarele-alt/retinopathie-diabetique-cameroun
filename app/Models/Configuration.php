<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Configuration extends Model
{
    use HasFactory;

    protected $table = 'configurations';

    protected $fillable = [
        'cle',
        'valeur',
        'type',
        'groupe',
        'description',
        'updated_by'
    ];

    // Relations
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Méthodes utilitaires
    public function getValueAttribute()
    {
        switch ($this->type) {
            case 'integer':
                return (int) $this->valeur;
            case 'float':
                return (float) $this->valeur;
            case 'boolean':
                return (bool) $this->valeur;
            case 'json':
                return json_decode($this->valeur, true);
            default:
                return $this->valeur;
        }
    }
}