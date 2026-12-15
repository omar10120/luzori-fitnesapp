<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkoutDayExercise extends Model
{
    use HasFactory;

    protected $fillable = [ 'workout_id', 'workout_day_id', 'workout_day_section_id', 'exercise_id', 'video_gallery_id', 'sets', 'sequence', 'duration'];

    protected $casts = [
        'workout_id'              => 'integer',
        'workout_day_id'          => 'integer',
        'workout_day_section_id'  => 'integer',
        'exercise_id'             => 'integer',
        'video_gallery_id'        => 'integer',
        'sequence'                => 'integer',
    ];

    public function getSetsAttribute($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        return is_array($value) ? $value : json_decode($value, true);
    }

    public function setSetsAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['sets'] = json_encode($value);
        } else {
            $this->attributes['sets'] = $value;
        }
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class, 'exercise_id', 'id');
    }

    public function videoGallery()
    {
        return $this->belongsTo(VideoGallery::class, 'video_gallery_id', 'id');
    }

    public function section()
    {
        return $this->belongsTo(WorkoutDaySection::class, 'workout_day_section_id', 'id');
    }

    public function scopeFindWorkoutDayExercise($query, $workout_id = null, $workout_day_id = null, $exercise_id = null) {

        $query->when($workout_id != null, function ($q) use($workout_id) {
            return $q->where('workout_id', $workout_id);
        });

        $query->when($workout_day_id != null, function ($q) use($workout_day_id) {
            return $q->where('workout_day_id', $workout_day_id);
        });

        $query->when($exercise_id != null, function ($q) use($exercise_id) {
            return $q->where('exercise_id', $exercise_id);
        });

        return $query;
    }

    public function getIsCompletedAttribute()
    {
        $user_workout = UserExercise::myUserExercise()
                    ->where('exercise_id', $this->exercise_id)
                    ->where('workout_id', $this->workout_id)
                    ->where('workout_day_id', $this->workout_day_id)
                    ->exists();
        
        return $user_workout;
    }
  
    public function workout()
    {
        return $this->belongsTo(Workout::class, 'workout_id');
    }

    public function workoutDay()
    {
        return $this->belongsTo(WorkoutDay::class, 'workout_day_id');
    }

}
