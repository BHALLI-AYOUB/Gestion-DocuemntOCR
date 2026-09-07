<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public $timestamps = false;
    protected $table = 'services'; // au cas où
 use HasFactory;
    protected $fillable = ['nomService']; // ou autres colonnes

    public function users()
    {
        return $this->belongsToMany(User::class, 'service_user');
    }
    public function departmentAssignments()
    {
        return $this->hasMany(DepartmentAssignment::class, 'department_name', 'nomService');
    }
}
