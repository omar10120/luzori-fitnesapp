<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResistanceTechnique extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'has_value',
        'status',
    ];

    protected $casts = [
        'has_value' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
