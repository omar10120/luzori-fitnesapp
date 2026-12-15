<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientInjury extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'injure_id',
        'prevented_movements',
        'reassessment_date',
        'reassessment_status',
        'notes',
        'team_notes',
        'doctor_notes',
    ];

    protected $casts = [
        'reassessment_date' => 'date',
        'prevented_movements' => 'array',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function injure()
    {
        return $this->belongsTo(Injure::class, 'injure_id', 'id');
    }
}
