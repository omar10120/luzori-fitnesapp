<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientAppRequest extends Model
{
    protected $fillable = [
        'user_id',
        'request_type',
        'exercise_name',
        'reason',
        'status',
        'is_read',
        'workout_ref',
        'meal_name',
        'note',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeWorkout($query)
    {
        return $query->where('request_type', 'workout');
    }

    public function scopeDiet($query)
    {
        return $query->where('request_type', 'diet');
    }
}
