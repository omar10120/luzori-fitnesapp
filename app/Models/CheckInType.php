<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckInType extends Model
{
    protected $fillable = ['name_ar', 'name_en', 'status'];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function getDisplayNameAttribute(): string
    {
        return app()->getLocale() === 'ar' && $this->name_ar
            ? $this->name_ar
            : ($this->name_en ?: $this->name_ar);
    }
}
