<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramDayExercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_day_id',
        'exercise_id',
        'sets',
        'sequence',
    ];

    // Automatically cast the 'sets' JSON to an array
    protected $casts = [
        'sets' => 'array',
    ];

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }

    public function programDay()
    {
        return $this->belongsTo(ProgramDay::class);
    }
}