<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResistanceKey extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'value', 'status'];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
