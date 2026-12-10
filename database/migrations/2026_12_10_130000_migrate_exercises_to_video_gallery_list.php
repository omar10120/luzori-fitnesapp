<?php

use App\Models\Exercise;
use App\Models\VideoGallery;
use App\Models\WorkoutDayExercise;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('video_galleries', function (Blueprint $table) {
            if (!Schema::hasColumn('video_galleries', 'source_exercise_id')) {
                $table->unsignedBigInteger('source_exercise_id')->nullable()->after('name');
                $table->foreign('source_exercise_id')->references('id')->on('exercises')->nullOnDelete();
            }
        });

        Schema::table('workout_day_exercises', function (Blueprint $table) {
            if (!Schema::hasColumn('workout_day_exercises', 'video_gallery_id')) {
                $table->unsignedBigInteger('video_gallery_id')->nullable()->after('exercise_id');
                $table->foreign('video_gallery_id')->references('id')->on('video_galleries')->nullOnDelete();
            }
        });

        // Migrate existing exercises (name + video/image) into the exercise list (video_galleries)
        Exercise::query()->orderBy('id')->each(function (Exercise $exercise) {
            $exists = VideoGallery::where('source_exercise_id', $exercise->id)->exists();
            if ($exists) {
                return;
            }

            $gallery = VideoGallery::create([
                'name' => $exercise->title,
                'source_exercise_id' => $exercise->id,
            ]);

            $videoMedia = $exercise->getFirstMedia('exercise_video');
            if ($videoMedia) {
                try {
                    $videoMedia->copy($gallery, 'gallery_video');
                } catch (\Throwable $e) {
                    // ignore copy failures for missing files
                }
            }

            $imageMedia = $exercise->getFirstMedia('exercise_image');
            if ($imageMedia) {
                try {
                    $imageMedia->copy($gallery, 'gallery_thumbnail');
                } catch (\Throwable $e) {
                    // ignore
                }
            }
        });

        // Link existing workout day exercises to the new gallery items when possible
        WorkoutDayExercise::query()
            ->whereNotNull('exercise_id')
            ->whereNull('video_gallery_id')
            ->orderBy('id')
            ->each(function (WorkoutDayExercise $row) {
                $galleryId = VideoGallery::where('source_exercise_id', $row->exercise_id)->value('id');
                if ($galleryId) {
                    $row->video_gallery_id = $galleryId;
                    $row->save();
                }
            });
    }

    public function down(): void
    {
        Schema::table('workout_day_exercises', function (Blueprint $table) {
            if (Schema::hasColumn('workout_day_exercises', 'video_gallery_id')) {
                $table->dropForeign(['video_gallery_id']);
                $table->dropColumn('video_gallery_id');
            }
        });

        Schema::table('video_galleries', function (Blueprint $table) {
            if (Schema::hasColumn('video_galleries', 'source_exercise_id')) {
                $table->dropForeign(['source_exercise_id']);
                $table->dropColumn('source_exercise_id');
            }
        });
    }
};
