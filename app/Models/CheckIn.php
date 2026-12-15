<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckIn extends Model
{
    protected $fillable = [
        'name',
        'request_every_days',
        'related_program_id',
        'language',
        'check_in_type_id',
        'next_assessment_id',
        'send_automatic',
        'status',
    ];

    protected $casts = [
        'send_automatic' => 'boolean',
        'request_every_days' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function type()
    {
        return $this->belongsTo(CheckInType::class, 'check_in_type_id');
    }

    public function nextAssessment()
    {
        return $this->belongsTo(self::class, 'next_assessment_id');
    }

    public function relatedProgram()
    {
        return $this->belongsTo(Program::class, 'related_program_id');
    }

    public function forms()
    {
        return $this->belongsToMany(CheckInForm::class, 'check_in_check_in_form', 'check_in_id', 'check_in_form_id');
    }

    public function answers()
    {
        return $this->hasMany(CheckInAnswer::class, 'check_in_id');
    }
}
