<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Controls extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'control_code',
        'title',
        'description',
        'policy_id',
        'owner_id',
        'status',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $control) {
            if (empty($control->control_code)) {
                $control->control_code = 'CTRL-' . Str::upper(Str::random(5));
            }
        });
    }

    public function risks()
    {
        return $this->belongsToMany(Risks::class, 'risk_controls');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function policy()
    {
        return $this->belongsTo(Policies::class, 'policy_id');
    }

    public function requirements()
    {
        return $this->belongsToMany(ComplianceRequirement::class, 'compliance_requirement_control', 'control_id', 'requirement_id')
            ->withPivot(['coverage', 'notes'])
            ->withTimestamps();
    }
}
