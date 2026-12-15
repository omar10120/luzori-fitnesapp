<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientMedicalCase extends Model
{
    protected $fillable = [
        'user_id',
        'created_by',
        'added_to_whatsapp',
        'note',
        'doctor_note',
        'reassessment_date',
        'drugs',
        'diseases',
        'medical_tests',
    ];

    protected $casts = [
        'added_to_whatsapp' => 'boolean',
        'reassessment_date' => 'date',
        'diseases' => 'array',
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
