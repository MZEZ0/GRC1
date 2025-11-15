<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Risks extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'risk_code',
        'title',
        'description',
        'category',
        'likelihood',
        'impact',
        'risk_score',
        'severity',
        'mitigation_plan',
        'owner_id',
        'status',
        'treatment_due_at',
        'closed_at',
    ];

    protected $casts = [
        'likelihood' => 'integer',
        'impact' => 'integer',
        'risk_score' => 'integer',
        'treatment_due_at' => 'date',
        'closed_at' => 'datetime',
        'mitigation_plan' => 'encrypted',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $risk) {
            if (empty($risk->risk_code)) {
                $risk->risk_code = 'RSK-' . Str::upper(Str::random(6));
            }

            static::hydrateCalculatedAttributes($risk);
        });

        static::updating(function (self $risk) {
            static::hydrateCalculatedAttributes($risk);
        });
    }

    protected static function hydrateCalculatedAttributes(self $risk): void
    {
        if ($risk->likelihood && $risk->impact) {
            $score = max(1, min(25, $risk->likelihood * $risk->impact));
            $risk->risk_score = $score;

            $risk->severity = match (true) {
                $score >= 20 => 'critical',
                $score >= 12 => 'high',
                $score >= 6 => 'medium',
                default => 'low',
            };
        }
    }

    public function controls()
    {
        return $this->belongsToMany(Controls::class, 'risk_controls');
    }

    public function mitigations()
    {
        return $this->hasMany(Mitigations::class, 'risk_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function scopeOverdue($query)
    {
        return $query->whereNotNull('treatment_due_at')
            ->whereDate('treatment_due_at', '<', now()->toDateString())
            ->where('status', '!=', 'closed');
    }
}
