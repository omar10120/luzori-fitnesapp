<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientGroup extends Model
{
    protected $fillable = ['name', 'color', 'status'];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function clients()
    {
        return $this->hasMany(User::class, 'client_group_id');
    }
}
