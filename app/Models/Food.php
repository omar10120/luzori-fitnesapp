<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Food extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'foods';

    protected $fillable = [
        'name',
        'calories',
        'carbs',
        'protein',
        'fat',
        'servings',
    ];

    protected $casts = [
        'calories' => 'float',
        'carbs' => 'float',
        'protein' => 'float',
        'fat' => 'float',
        'servings' => 'float',
    ];

    public function getImageUrlAttribute()
    {
        return getMediaFileExit($this, 'food_image')
            ? getSingleMedia($this, 'food_image', null)
            : asset('images/file.png');
    }

    /**
     * Scale macros for a given grams amount.
     * `servings` is the base grams the stored macros refer to.
     */
    public function macrosForGrams($grams): array
    {
        $base = (float) $this->servings;
        $factor = $base > 0 ? ((float) $grams / $base) : 0;

        return [
            'calories' => round($this->calories * $factor, 2),
            'carbs' => round($this->carbs * $factor, 2),
            'protein' => round($this->protein * $factor, 2),
            'fat' => round($this->fat * $factor, 2),
            'servings' => round($factor, 2),
        ];
    }
}
