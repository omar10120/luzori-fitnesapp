<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workouts', function (Blueprint $table) {
            if (!Schema::hasColumn('workouts', 'price')) {
                $table->decimal('price', 10, 2)->nullable()->after('is_premium');
            }
        });

        Schema::table('workout_days', function (Blueprint $table) {
            if (!Schema::hasColumn('workout_days', 'name')) {
                $table->string('name')->nullable()->after('workout_id');
            }
            if (!Schema::hasColumn('workout_days', 'weekday')) {
                $table->string('weekday')->nullable()->after('name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('workouts', function (Blueprint $table) {
            if (Schema::hasColumn('workouts', 'price')) {
                $table->dropColumn('price');
            }
        });

        Schema::table('workout_days', function (Blueprint $table) {
            if (Schema::hasColumn('workout_days', 'weekday')) {
                $table->dropColumn('weekday');
            }
            if (Schema::hasColumn('workout_days', 'name')) {
                $table->dropColumn('name');
            }
        });
    }
};
