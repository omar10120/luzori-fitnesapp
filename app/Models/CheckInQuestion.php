<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckInQuestion extends Model
{
    protected $fillable = ['title', 'slug', 'question_type', 'options', 'language', 'label_id', 'status'];

    protected $casts = [
        'options' => 'array',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function label()
    {
        return $this->belongsTo(CheckInLabel::class, 'label_id');
    }

    public function forms()
    {
        return $this->belongsToMany(CheckInForm::class, 'check_in_form_question', 'check_in_question_id', 'check_in_form_id')
            ->withPivot('sequence');
    }
}
