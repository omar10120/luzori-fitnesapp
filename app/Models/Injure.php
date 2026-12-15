<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Injure extends Model
{
    use HasFactory;

    protected $table = 'injures';

    protected $fillable = ['name_ar', 'name_en', 'status'];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function clientInjuries()
    {
        return $this->hasMany(ClientInjury::class, 'injure_id', 'id');
    }

    public function getDisplayNameAttribute(): string
    {
        $locale = app()->getLocale();

        if ($locale === 'ar' && $this->name_ar) {
            return $this->name_ar;
        }

        return $this->name_en ?: $this->name_ar;
    }
}
