<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fitness_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::table('workouts', function (Blueprint $table) {
            if (!Schema::hasColumn('workouts', 'plan_type')) {
                $table->string('plan_type')->default('resistance')->after('visibility');
            }
            if (!Schema::hasColumn('workouts', 'is_free')) {
                $table->boolean('is_free')->default(false)->after('plan_type');
            }
            if (!Schema::hasColumn('workouts', 'fitness_category_id')) {
                $table->unsignedBigInteger('fitness_category_id')->nullable()->after('is_free');
                $table->foreign('fitness_category_id')->references('id')->on('fitness_categories')->nullOnDelete();
            }
        });

        Schema::table('workout_days', function (Blueprint $table) {
            if (!Schema::hasColumn('workout_days', 'week_name')) {
                $table->string('week_name')->nullable()->after('week_number');
            }
        });

        Schema::table('workout_day_sections', function (Blueprint $table) {
            if (!Schema::hasColumn('workout_day_sections', 'time')) {
                $table->string('time')->nullable()->after('reps_max');
            }
            if (!Schema::hasColumn('workout_day_sections', 'rest_max')) {
                $table->boolean('rest_max')->default(false)->after('rest');
            }
        });
    }

    public function down(): void
    {
        Schema::table('workout_day_sections', function (Blueprint $table) {
            foreach (['time', 'rest_max'] as $col) {
                if (Schema::hasColumn('workout_day_sections', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('workout_days', function (Blueprint $table) {
            if (Schema::hasColumn('workout_days', 'week_name')) {
                $table->dropColumn('week_name');
            }
        });

        Schema::table('workouts', function (Blueprint $table) {
            if (Schema::hasColumn('workouts', 'fitness_category_id')) {
                $table->dropForeign(['fitness_category_id']);
                $table->dropColumn('fitness_category_id');
            }
            foreach (['plan_type', 'is_free'] as $col) {
                if (Schema::hasColumn('workouts', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('fitness_categories');
    }
};
