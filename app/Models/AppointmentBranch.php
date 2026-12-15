<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentBranch extends Model
{
    protected $fillable = ['name', 'status'];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'branch_id');
    }
}
