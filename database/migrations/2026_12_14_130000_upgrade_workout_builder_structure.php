<?php

use App\Models\Exercise;
use App\Models\VideoGallery;
use App\Models\WorkoutDay;
use App\Models\WorkoutDayExercise;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workout_days', function (Blueprint $table) {
            if (!Schema::hasColumn('workout_days', 'week_number')) {
                $table->unsignedInteger('week_number')->default(1)->after('workout_id');
            }
            if (!Schema::hasColumn('workout_days', 'name_ar')) {
                $table->string('name_ar')->nullable()->after('name');
            }
            if (!Schema::hasColumn('workout_days', 'name_en')) {
                $table->string('name_en')->nullable()->after('name_ar');
            }
        });

        if (!Schema::hasTable('workout_day_sections')) {
            Schema::create('workout_day_sections', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('workout_id')->nullable();
                $table->unsignedBigInteger('workout_day_id')->nullable();
                $table->string('title')->nullable();
                $table->string('reps_type')->nullable()->default('reps_range');
                $table->unsignedInteger('sets')->nullable();
                $table->unsignedInteger('reps_min')->nullable();
                $table->unsignedInteger('reps_max')->nullable();
                $table->string('rest')->nullable();
                $table->string('technique')->nullable();
                $table->text('notes')->nullable();
                $table->unsignedInteger('sequence')->default(0);
                $table->timestamps();

                $table->foreign('workout_id')->references('id')->on('workouts')->onDelete('cascade');
                $table->foreign('workout_day_id')->references('id')->on('workout_days')->onDelete('cascade');
            });
        }

        Schema::table('workout_day_exercises', function (Blueprint $table) {
            if (!Schema::hasColumn('workout_day_exercises', 'workout_day_section_id')) {
                $table->unsignedBigInteger('workout_day_section_id')->nullable()->after('workout_day_id');
                $table->foreign('workout_day_section_id')->references('id')->on('workout_day_sections')->nullOnDelete();
            }
        });

        Schema::table('video_galleries', function (Blueprint $table) {
            if (!Schema::hasColumn('video_galleries', 'bodypart_ids')) {
                $table->json('bodypart_ids')->nullable()->after('source_exercise_id');
            }
            if (!Schema::hasColumn('video_galleries', 'equipment_ids')) {
                $table->json('equipment_ids')->nullable()->after('bodypart_ids');
            }
            if (!Schema::hasColumn('video_galleries', 'workout_type_ids')) {
                $table->json('workout_type_ids')->nullable()->after('equipment_ids');
            }
        });

        // Backfill gallery filter tags from source exercises
        VideoGallery::query()->whereNotNull('source_exercise_id')->each(function (VideoGallery $gallery) {
            $exercise = Exercise::find($gallery->source_exercise_id);
            if (!$exercise) {
                return;
            }
            $gallery->bodypart_ids = $exercise->bodypart_ids ?: [];
            $gallery->equipment_ids = $exercise->equipment_id ? [$exercise->equipment_id] : [];
            $gallery->save();
        });

        // Wrap existing day exercises into a default section
        WorkoutDay::query()->orderBy('id')->each(function (WorkoutDay $day) {
            $hasSection = Schema::hasTable('workout_day_sections')
                && \DB::table('workout_day_sections')->where('workout_day_id', $day->id)->exists();
            if ($hasSection) {
                return;
            }

            if (!(int) $day->week_number) {
                $day->week_number = 1;
            }
            if (!$day->name_en && $day->name) {
                $day->name_en = $day->name;
            }
            $day->save();

            $sectionId = \DB::table('workout_day_sections')->insertGetId([
                'workout_id' => $day->workout_id,
                'workout_day_id' => $day->id,
                'title' => 'Section 1',
                'reps_type' => 'reps_range',
                'sets' => 4,
                'reps_min' => 12,
                'reps_max' => 12,
                'rest' => '00:01:00',
                'technique' => null,
                'notes' => null,
                'sequence' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            WorkoutDayExercise::where('workout_day_id', $day->id)
                ->whereNull('workout_day_section_id')
                ->update(['workout_day_section_id' => $sectionId]);
        });
    }

    public function down(): void
    {
        Schema::table('workout_day_exercises', function (Blueprint $table) {
            if (Schema::hasColumn('workout_day_exercises', 'workout_day_section_id')) {
                $table->dropForeign(['workout_day_section_id']);
                $table->dropColumn('workout_day_section_id');
            }
        });

        Schema::dropIfExists('workout_day_sections');

        Schema::table('workout_days', function (Blueprint $table) {
            foreach (['week_number', 'name_ar', 'name_en'] as $col) {
                if (Schema::hasColumn('workout_days', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('video_galleries', function (Blueprint $table) {
            foreach (['bodypart_ids', 'equipment_ids', 'workout_type_ids'] as $col) {
                if (Schema::hasColumn('video_galleries', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
