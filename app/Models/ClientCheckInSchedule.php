<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class ClientCheckInSchedule extends Model
{
    protected $fillable = [
        'user_id',
        'check_in_id',
        'assigned_by',
        'status',
        'due_at',
        'next_check_in_at',
        'send_at',
        'submitted_at',
        'team_note',
        'note',
        'label_id',
    ];

    protected $casts = [
        'due_at' => 'datetime',
        'next_check_in_at' => 'datetime',
        'send_at' => 'datetime',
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

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function label()
    {
        return $this->belongsTo(CheckInLabel::class, 'label_id');
    }

    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('status', 'upcoming');
    }

    public function scopeUnsubmitted($query)
    {
        return $query->where('status', 'unsubmitted');
    }

    public function remainingDays(): int
    {
        $target = $this->next_check_in_at ?: $this->due_at;
        if (!$target) {
            return 0;
        }

        return max(0, Carbon::now()->startOfDay()->diffInDays(Carbon::parse($target)->startOfDay(), false));
    }
}
