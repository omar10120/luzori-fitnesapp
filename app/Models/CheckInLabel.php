<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckInLabel extends Model
{
    protected $fillable = ['name', 'name_ar', 'name_en', 'color', 'status'];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function getDisplayNameAttribute(): string
    {
        if ($this->name) {
            return $this->name;
        }

        return app()->getLocale() === 'ar' && $this->name_ar
            ? $this->name_ar
            : ($this->name_en ?: $this->name_ar ?: '-');
    }
}
