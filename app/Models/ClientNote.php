<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientNote extends Model
{
    protected $fillable = [
        'user_id',
        'contact_method',
        'contact_date',
        'status',
        'mobile_device',
        'minutes',
        'note',
        'agent_id',
    ];

    protected $casts = [
        'contact_date' => 'datetime',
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
