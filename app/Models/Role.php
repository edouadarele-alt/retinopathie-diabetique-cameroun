<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'name', 'display_name', 'description', 'permissions'
    ];

    protected $casts = [
        'permissions' => 'array'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function hasPermission($permission)
    {
        return $this->permissions && in_array($permission, $this->permissions);
    }

    // Rôles prédéfinis
    public static function getDefaultRoles()
    {
        return [
            'admin' => [
                'display_name' => 'Administrateur',
                'description' => 'Accès complet au système',
                'permissions' => ['*']
            ],
            'doctor' => [
                'display_name' => 'Médecin',
                'description' => 'Gestion des patients et consultations',
                'permissions' => ['view_patients', 'create_patients', 'edit_patients', 'delete_patients', 'view_consultations', 'create_consultations', 'edit_consultations', 'view_analyses', 'create_analyses']
            ],
            'secretary' => [
                'display_name' => 'Secrétaire',
                'description' => 'Gestion des rendez-vous et accueil',
                'permissions' => ['view_patients', 'create_patients', 'edit_patients', 'view_consultations', 'create_consultations']
            ],
            'viewer' => [
                'display_name' => 'Observateur',
                'description' => 'Visualisation uniquement',
                'permissions' => ['view_patients', 'view_consultations', 'view_analyses']
            ]
        ];
    }
}