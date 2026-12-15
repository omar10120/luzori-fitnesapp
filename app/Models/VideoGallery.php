<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class VideoGallery extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'name',
        'source_exercise_id',
        'bodypart_ids',
        'equipment_ids',
        'workout_type_ids',
        'injury_ids',
        'joint_ids',
        'movement_ids',
    ];

    protected $casts = [
        'source_exercise_id' => 'integer',
        'bodypart_ids' => 'array',
        'equipment_ids' => 'array',
        'workout_type_ids' => 'array',
        'injury_ids' => 'array',
        'joint_ids' => 'array',
        'movement_ids' => 'array',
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
