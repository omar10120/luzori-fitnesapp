<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanEndRequest extends Model
{
    protected $fillable = [
        'user_id',
        'plan_type',
        'plan_id',
        'check_in_id',
        'schedule_id',
        'status',
        'ends_at',
        'notified_at',
        'email_sent_at',
        'submitted_at',
    ];

    protected $casts = [
        'ends_at' => 'date',
        'notified_at' => 'datetime',
        'email_sent_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function checkIn()
    {
        return $this->belongsTo(CheckIn::class, 'check_in_id');
    }

    public function schedule()
    {
        return $this->belongsTo(ClientCheckInSchedule::class, 'schedule_id');
    }

    public function diet()
    {
        return $this->belongsTo(Diet::class, 'plan_id');
    }

    public function workout()
    {
        return $this->belongsTo(Workout::class, 'plan_id');
    }

    public function getPlanTitleAttribute(): string
    {
        if ($this->plan_type === 'diet') {
            return optional($this->diet)->title ?: ('#'.$this->plan_id);
        }

        return optional($this->workout)->title ?: ('#'.$this->plan_id);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('status', 'upcoming');
    }

    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }
}
