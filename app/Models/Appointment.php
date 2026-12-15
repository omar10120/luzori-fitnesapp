<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'user_id',
        'staff_id',
        'branch_id',
        'client_group_id',
        'title',
        'starts_at',
        'ends_at',
        'status',
        'note',
        'created_by',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function branch()
    {
        return $this->belongsTo(AppointmentBranch::class, 'branch_id');
    }

    public function clientGroup()
    {
        return $this->belongsTo(ClientGroup::class, 'client_group_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function toCalendarEvent(): array
    {
        $clientName = optional($this->client)->display_name;
        $title = $this->title ?: ($clientName ?: __('message.appointment'));

        return [
            'id' => $this->id,
            'title' => $title,
            'start' => optional($this->starts_at)->toIso8601String(),
            'end' => optional($this->ends_at ?: optional($this->starts_at)->copy()->addMinutes(30))->toIso8601String(),
            'backgroundColor' => $this->status === 'cancelled' ? '#9CA3AF' : '#111827',
            'borderColor' => '#FACC15',
            'textColor' => '#FACC15',
            'extendedProps' => [
                'user_id' => $this->user_id,
                'staff_id' => $this->staff_id,
                'branch_id' => $this->branch_id,
                'client_group_id' => $this->client_group_id,
                'status' => $this->status,
                'note' => $this->note,
                'client' => $clientName,
                'staff' => optional($this->staff)->display_name,
            ],
        ];
    }
}
