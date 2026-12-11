<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $table = 'audit_logs';

    protected $fillable = [
        'user_id',
        'action',
        'table_concernee',
        'record_id',
        'donnees_avant',
        'donnees_apres',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'donnees_avant' => 'array',
        'donnees_apres' => 'array'
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}