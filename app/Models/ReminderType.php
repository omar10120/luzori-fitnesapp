<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReminderType extends Model
{
    protected $fillable = ['name', 'color', 'status'];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
