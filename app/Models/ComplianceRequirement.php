<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ComplianceRequirement extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'framework_id',
        'reference_code',
        'title',
        'description',
        'category',
        'status',
        'priority',
        'guidance',
    ];

    protected $casts = [
        'priority' => 'integer',
    ];

    public function framework()
    {
        return $this->belongsTo(ComplianceFrameworks::class, 'framework_id');
    }

    public function controls()
    {
        return $this->belongsToMany(Controls::class, 'compliance_requirement_control', 'requirement_id', 'control_id')
            ->withPivot(['coverage', 'notes'])
            ->withTimestamps();
    }

    public function evidence()
    {
        return $this->hasMany(ComplianceEvidence::class, 'requirement_id');
    }

    public function assessmentResults()
    {
        return $this->hasMany(AssessmentResult::class, 'requirement_id');
    }
}
