<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assessments extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'owner',
        'framework_id',
        'auditor_id',
        'assessment_date',
        'status',
        'summary',
        'score',
    ];

    protected $casts = [
        'assessment_date' => 'date',
        'score' => 'integer',
    ];

    public function framework()
    {
        return $this->belongsTo(ComplianceFrameworks::class, 'framework_id');
    }

    public function auditor()
    {
        return $this->belongsTo(User::class, 'auditor_id');
    }

    public function results()
    {
        return $this->hasMany(AssessmentResult::class, 'assessment_id');
    }
}
