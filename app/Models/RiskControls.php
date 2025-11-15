<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiskControls extends Model
{
    use HasFactory;

    protected $fillable = [
        'risk_id',
        'control_id',
    ];

    public function risk()
    {
        return $this->belongsTo(Risks::class, 'risk_id');
    }

    public function control()
    {
        return $this->belongsTo(Controls::class, 'control_id');
    }
}
