<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssessmentResult extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'assessment_id',
        'requirement_id',
        'result',
        'comments',
    ];

    protected $casts = [
        'result' => 'string',
    ];

    public function assessment()
    {
        return $this->belongsTo(Assessments::class, 'assessment_id');
    }

    public function requirement()
    {
        return $this->belongsTo(ComplianceRequirement::class, 'requirement_id');
    }
}
