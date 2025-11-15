<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplianceEvidence extends Model
{
    use HasFactory;

    protected $fillable = [
        'requirement_id',
        'uploaded_by',
        'document_name',
        'document_path',
        'description',
    ];

    public function requirement()
    {
        return $this->belongsTo(ComplianceRequirement::class, 'requirement_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
