<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Policies extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'title',
        'category',
        'description',
        'document_path',
        'status',
        'owner_id',
        'review_date',
    ];

    protected $casts = [
        'review_date' => 'date',
        'description' => 'encrypted',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
