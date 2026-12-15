<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;


class Workout extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;
    use HasSlug;

    protected $fillable = [ 'user_id', 'title', 'slug', 'description', 'status', 'workout_type_id', 'level_id', 'is_premium', 'visibility', 'price', 'plan_type', 'is_free', 'fitness_category_id', 'mobility_category_id', 'duration_days' ];

    protected $casts = [
        'workout_type_id'       => 'integer',
        'level_id'              => 'integer',
        'is_premium'            => 'integer',
        'user_id'               => 'integer',
        'price'                 => 'float',
        'is_free'               => 'boolean',
        'fitness_category_id'   => 'integer',
        'mobility_category_id'  => 'integer',
        'duration_days'         => 'integer',
    ];

    public function getEndsAtAttribute()
    {
        $days = (int) ($this->duration_days ?: $this->workoutDay()->count());
        if ($days <= 0 || !$this->created_at) {
            return null;
        }

        return $this->created_at->copy()->addDays($days);
    }

    public function fitnessCategory()
    {
        return $this->belongsTo(FitnessCategory::class, 'fitness_category_id', 'id');
    }

    public function mobilityCategory()
    {
        return $this->belongsTo(MobilityCategory::class, 'mobility_category_id', 'id');
    }

    public function scopePlanType($query, string $type = 'resistance')
    {
        return $query->where('plan_type', $type);
    }

    public function workouttype()
    {
        return $this->belongsTo(WorkoutType::class, 'workout_type_id', 'id');
    }

    public function level()
    {
        return $this->belongsTo(Level::class, 'level_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }


    public function workoutDayExercise()
    {
        return $this->hasMany(WorkoutDayExercise::class, 'workout_id', 'id');
    }

    public function workoutDay()
    {
        return $this->hasMany(WorkoutDay::class, 'workout_id', 'id');
    }
    
    public function userFavouriteWorkout()
    {
        return $this->hasMany(UserFavouriteWorkout::class, 'workout_id', 'id');
    }
    public function userAssignWorkout()
    {
        return $this->hasMany(AssignWorkout::class, 'workout_id', 'id');
    }

    public function scopeMyWorkout($query, $user_id =null)
    {
        $user = auth()->user();

        if($user->hasRole(['user'])){
            $query = $query->whereHas('userFavouriteWorkout', function ($q) use($user) {
                $q->where('user_id', $user->id);
            });
        }

        if($user_id != null) {
            return $query->whereHas('userAssignWorkout', function ($q) use($user_id) {
                $q->where('user_id', $user_id);
            });
             
        }

        return $query;
    }
    public function scopeMyAssignWorkout($query, $user_id =null)
    {
        $user = auth()->user();

        if($user->hasRole(['user'])){
            $query = $query->whereHas('userAssignWorkout', function ($q) use($user) {
                $q->where('user_id', $user->id);
            });
        }

        return $query;
    }

    public function workoutExercise() {
        return $this->hasManyThrough(
            WorkoutDayExercise::class,
            WorkoutDay::class,
        );
    }

    public function getIsFavoriteAttribute()
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        return $this->userFavouriteWorkout()
            ->where('user_id', $user->id)
            ->exists();
    }
    
    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
                    ->generateSlugsFrom('title')
                    ->saveSlugsTo('slug')
                    ->doNotGenerateSlugsOnUpdate();
    }

    protected static function boot()
    {
        parent::boot();

        static::deleted(function ($row) {
            $row->workoutDay()->delete();
            $row->userFavouriteWorkout()->delete();
            $row->userAssignWorkout()->delete();
        });
    }

    public function isAccessible($subscription_system = null, $is_premium = 0, $user = null)
    {
        $is_accessible = false;

        if( $subscription_system == 1 && $is_premium) {
            if( $user != null && $user->is_subscribe) {
                $is_accessible = true;
            }
        } else {
            $is_accessible = true;
        }

        return $is_accessible;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');  
    }

    public function scopeMyNotAssignWorkout($query)
    {
        return $query->whereDoesntHave('userAssignWorkout', function ($q) {
            $q->where('user_id', request('user_id'));
        });
    }

    public function scopeShowAssignPrivateWorkout($query, $user_id = null)
    {
        $user = auth('sanctum')->user();

        return $query->where(function ($q) use ($user) {

            $q->where('visibility', 'public');
            if ($user) {
                $q->orWhere(function ($q1) use ($user) {
                    $q1->where('visibility', 'private')
                        ->where(function ($q2) use ($user) {
                            $q2->where('user_id', $user->id)
                                ->orWhereHas('userAssignWorkout', fn ($q3) =>
                                    $q3->where('user_id', $user->id)
                                );
                        });
                });
            }
        });
    }
    public function scopeOrderByMyFavouriteDesc($query)
    {
        return $query
            ->withMax(
                ['userFavouriteWorkout as favourited_at' => fn ($q) =>
                    $q->where('user_id', auth()->id())
                ],
                'created_at'
            )
            ->orderByDesc('favourited_at');
    }
    public function scopeOrderByMyAssignDesc($query)
    {
        return $query
            ->withMax(
                ['userAssignWorkout as assigned_at' => function ($q) {
                    $q->where('user_id', auth()->id());
                }],
                'created_at'
            )
            ->orderByDesc('assigned_at');
    }
}
