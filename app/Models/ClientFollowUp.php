<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientFollowUp extends Model
{
    protected $fillable = [
        'user_id',
        'contact_method',
        'status',
        'last_contact_at',
        'mobile_device',
        'minutes',
        'note',
        'agent_id',
    ];

    protected $casts = [
        'last_contact_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}
