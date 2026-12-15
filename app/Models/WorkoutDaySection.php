<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkoutDaySection extends Model
{
    use HasFactory;

    protected $fillable = [
        'workout_id',
        'workout_day_id',
        'title',
        'reps_type',
        'sets',
        'reps_min',
        'reps_max',
        'time',
        'rest',
        'rest_max',
        'technique',
        'resistance_technique_id',
        'notes',
        'sequence',
    ];

    protected $casts = [
        'workout_id' => 'integer',
        'workout_day_id' => 'integer',
        'resistance_technique_id' => 'integer',
        'sets' => 'integer',
        'reps_min' => 'integer',
        'reps_max' => 'integer',
        'rest_max' => 'boolean',
        'sequence' => 'integer',
    ];

    public function workout()
    {
        return $this->belongsTo(Workout::class, 'workout_id', 'id');
    }

    public function workoutDay()
    {
        return $this->belongsTo(WorkoutDay::class, 'workout_day_id', 'id');
    }

    public function exercises()
    {
        return $this->hasMany(WorkoutDayExercise::class, 'workout_day_section_id', 'id')->orderBy('sequence');
    }

    public function resistanceTechnique()
    {
        return $this->belongsTo(ResistanceTechnique::class, 'resistance_technique_id', 'id');
    }

    protected static function boot()
    {
        parent::boot();
        static::deleted(function ($row) {
            $row->exercises()->delete();
        });
    }
}
