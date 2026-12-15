<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientObservation extends Model
{
    protected $fillable = [
        'user_id',
        'created_by',
        'body',
        'related_program',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
