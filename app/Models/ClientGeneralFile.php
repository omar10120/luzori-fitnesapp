<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ClientGeneralFile extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'program',
        'file_name',
        'file_path',
        'type',
        'created_by',
        'status',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('general_file')->singleFile();
    }
}
