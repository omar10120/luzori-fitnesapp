<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'schedule_type',
        'reminder_type_id',
        'reminder_date',
        'reminder_time',
        'repeat_every',
        'special_list',
        'note',
        'status',
        'assigned_to',
        'created_by',
    ];

    protected $casts = [
        'reminder_date' => 'date',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reminderType()
    {
        return $this->belongsTo(ReminderType::class, 'reminder_type_id');
    }
}
