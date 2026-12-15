<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckInAnswer extends Model
{
    protected $fillable = [
        'check_in_id',
        'check_in_form_id',
        'user_id',
        'question_id',
        'answer',
        'status',
    ];

    public function checkIn()
    {
        return $this->belongsTo(CheckIn::class, 'check_in_id');
    }

    public function form()
    {
        return $this->belongsTo(CheckInForm::class, 'check_in_form_id');
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function question()
    {
        return $this->belongsTo(CheckInQuestion::class, 'question_id');
    }
}
