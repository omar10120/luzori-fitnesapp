<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            if (!Schema::hasColumn('packages', 'can_edit_workout')) {
                $table->boolean('can_edit_workout')->default(false)->after('food_recognition_limit');
            }
            if (!Schema::hasColumn('packages', 'includes_follow_up')) {
                $table->boolean('includes_follow_up')->default(false)->after('can_edit_workout');
            }
            if (!Schema::hasColumn('packages', 'workout_programs_limit')) {
                $table->unsignedInteger('workout_programs_limit')->nullable()->after('includes_follow_up');
            }
            if (!Schema::hasColumn('packages', 'diet_programs_limit')) {
                $table->unsignedInteger('diet_programs_limit')->nullable()->after('workout_programs_limit');
            }
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            foreach (['can_edit_workout', 'includes_follow_up', 'workout_programs_limit', 'diet_programs_limit'] as $col) {
                if (Schema::hasColumn('packages', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
