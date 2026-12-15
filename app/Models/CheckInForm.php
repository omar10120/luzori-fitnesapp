<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckInForm extends Model
{
    protected $fillable = ['name', 'language', 'check_in_type_id', 'status'];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function type()
    {
        return $this->belongsTo(CheckInType::class, 'check_in_type_id');
    }

    public function questions()
    {
        return $this->belongsToMany(CheckInQuestion::class, 'check_in_form_question', 'check_in_form_id', 'check_in_question_id')
            ->withPivot('sequence')
            ->orderBy('check_in_form_question.sequence');
    }

    public function checkIns()
    {
        return $this->belongsToMany(CheckIn::class, 'check_in_check_in_form', 'check_in_form_id', 'check_in_id');
    }
}
