<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class WorkoutType extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;
    use HasSlug;

    protected $fillable = ['user_id', 'title', 'name_ar', 'name_en', 'slug', 'rate', 'status'];

    protected $casts = [
        'rate' => 'integer',
        'user_id' => 'integer',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(function ($model) {
                return $model->name_en ?: ($model->title ?: 'workout-type');
            })
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function getDisplayNameAttribute(): string
    {
        $locale = app()->getLocale();

        if ($locale === 'ar' && $this->name_ar) {
            return $this->name_ar;
        }

        return $this->name_en ?: ($this->title ?: $this->name_ar ?: '');
    }

    protected static function booted()
    {
        static::saving(function (WorkoutType $row) {
            $row->title = $row->name_en ?: ($row->name_ar ?: $row->title);
            if (!$row->status) {
                $row->status = 'active';
            }
        });
    }
}
