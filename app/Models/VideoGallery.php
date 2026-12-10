<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class VideoGallery extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = ['name', 'source_exercise_id'];

    protected $casts = [
        'source_exercise_id' => 'integer',
    ];

    public function sourceExercise()
    {
        return $this->belongsTo(Exercise::class, 'source_exercise_id', 'id');
    }

    public function getVideoUrlAttribute()
    {
        return getMediaFileExit($this, 'gallery_video')
            ? getSingleMedia($this, 'gallery_video', null)
            : null;
    }

    public function getThumbnailUrlAttribute()
    {
        if (getMediaFileExit($this, 'gallery_thumbnail')) {
            return getSingleMedia($this, 'gallery_thumbnail', null);
        }

        return $this->video_url;
    }
}
