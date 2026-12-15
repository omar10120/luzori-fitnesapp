<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientCall extends Model
{
    protected $fillable = [
        'user_id',
        'note',
        'call_date',
        'minutes',
        'sections',
        'agent_id',
    ];

    protected $casts = [
        'call_date' => 'datetime',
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
