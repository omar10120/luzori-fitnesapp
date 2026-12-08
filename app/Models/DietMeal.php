<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DietMeal extends Model
{
    use HasFactory;

    protected $fillable = ['diet_id', 'name', 'sort_order'];

    protected $casts = [
        'diet_id' => 'integer',
        'sort_order' => 'integer',
    ];

    public function diet()
    {
        return $this->belongsTo(Diet::class);
    }

    public function foods()
    {
        return $this->hasMany(DietMealFood::class)->orderBy('sort_order');
    }
}
