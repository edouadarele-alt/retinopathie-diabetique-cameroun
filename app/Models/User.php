<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'specialite',
        'hopital',
        'ville',
        'region',
        'pays',
        'is_active',
        'role_id'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'role' => 'string',
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean'
    ];

    /**
     * Relation avec le rôle
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Vérifie si l'utilisateur a un rôle spécifique
     */
    public function hasRole($roleName): bool
    {
        // Vérifier d'abord le champ role direct
        if ($this->role === $roleName) {
            return true;
        }
        
        // Puis vérifier la relation role
        if ($this->relationLoaded('role') && $this->role) {
            return $this->role->name === $roleName;
        }
        
        return false;
    }

    /**
     * Vérifie si l'utilisateur a une permission spécifique
     */
    public function hasPermission($permission): bool
    {
        // Vérifier les permissions via le rôle
        if (!$this->relationLoaded('role')) {
            $this->load('role');
        }
        
        if (!$this->role || !$this->role->permissions) {
            return false;
        }
        
        return in_array($permission, $this->role->permissions);
    }

    // Relations
    public function patients()
    {
        return $this->hasMany(Patient::class, 'created_by');
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class, 'medecin_id');
    }

    public function aiAnalyses()
    {
        return $this->hasMany(AiAnalysis::class, 'valide_par_medecin');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopeByRoleId($query, $roleId)
    {
        return $query->where('role_id', $roleId);
    }

    // Méthodes utilitaires - AJOUTER CES MÉTHODES
    public function isAdmin(): bool
    {
        return $this->hasRole('admin') || $this->hasRole('super_admin');
    }

    public function isMedecin(): bool
    {
        return $this->hasRole('medecin');
    }

    public function isOphtalmologue(): bool
    {
        return $this->hasRole('ophtalmologue');
    }

    public function isTechnicien(): bool
    {
        return $this->hasRole('technicien');
    }

    public function isPatient(): bool
    {
        return $this->hasRole('patient');
    }

    /**
     * Récupère le nom du rôle
     */
    public function getRoleNameAttribute(): string
    {
        if ($this->role) {
            return $this->role;
        }
        
        if ($this->relationLoaded('role') && $this->role) {
            return $this->role->name;
        }
        
        return 'non_assigné';
    }

    /**
     * Récupère l'affichage du rôle
     */
    public function getRoleDisplayAttribute(): string
    {
        $roles = [
            'admin' => 'Administrateur',
            'super_admin' => 'Super Administrateur',
            'medecin' => 'Médecin',
            'ophtalmologue' => 'Ophtalmologue',
            'technicien' => 'Technicien',
            'patient' => 'Patient'
        ];
        
        return $roles[$this->role_name] ?? $this->role_name;
    }
}