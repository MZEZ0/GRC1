<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ComplianceFrameworks extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'version',
        'description',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'date',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $framework) {
            if (empty($framework->slug)) {
                $framework->slug = Str::slug($framework->name);
            }
        });
    }

    public function requirements()
    {
        return $this->hasMany(ComplianceRequirement::class, 'framework_id');
    }

    public function assessments()
    {
        return $this->hasMany(Assessments::class, 'framework_id');
    }
}
