<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mitigations extends Model
{
    use HasFactory;

    protected $fillable = [
        'risk_id',
        'title',
        'description',
        'owner_id',
        'status',
        'due_date',
    ];

    protected $casts = [
        'due_date' => 'date',
        'description' => 'encrypted',
    ];

    public function risk()
    {
        return $this->belongsTo(Risks::class, 'risk_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
