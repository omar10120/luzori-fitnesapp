<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientInbodyRecord extends Model
{
    protected $fillable = [
        'user_id',
        'created_by',
        'recorded_at',
        'weight',
        'body_fat',
        'muscle_mass',
        'bmi',
        'visceral_fat',
        'notes',
    ];

    protected $casts = [
        'recorded_at' => 'date',
        'weight' => 'float',
        'body_fat' => 'float',
        'muscle_mass' => 'float',
        'bmi' => 'float',
        'visceral_fat' => 'float',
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
