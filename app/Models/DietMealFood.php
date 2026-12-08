<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DietMealFood extends Model
{
    use HasFactory;

    protected $fillable = ['diet_meal_id', 'food_id', 'grams', 'sort_order'];

    protected $casts = [
        'diet_meal_id' => 'integer',
        'food_id' => 'integer',
        'grams' => 'float',
        'sort_order' => 'integer',
    ];

    public function meal()
    {
        return $this->belongsTo(DietMeal::class, 'diet_meal_id');
    }

    public function food()
    {
        return $this->belongsTo(Food::class);
    }

    public function getScaledMacrosAttribute(): array
    {
        if (!$this->food) {
            return ['calories' => 0, 'carbs' => 0, 'protein' => 0, 'fat' => 0, 'servings' => 0];
        }

        return $this->food->macrosForGrams($this->grams);
    }
}
