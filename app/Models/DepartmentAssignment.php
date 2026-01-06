<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepartmentAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_name',
        'assigned_by',
        'assigned_at'
    ];

    protected $casts = [
        'assigned_at' => 'datetime'
    ];

    /**
     * Relation avec l'utilisateur affecté
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec l'utilisateur qui a fait l'affectation
     */
    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * Scope pour récupérer les affectations par département
     */
    public function scopeByDepartment($query, $department)
    {
        return $query->where('department_name', $department);
    }

    /**
     * Scope pour récupérer les affectations par utilisateur
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}