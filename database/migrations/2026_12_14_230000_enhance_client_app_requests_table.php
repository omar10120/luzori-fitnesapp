<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('client_app_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('client_app_requests', 'exercise_name')) {
                $table->string('exercise_name')->nullable()->after('request_type');
            }
            if (!Schema::hasColumn('client_app_requests', 'reason')) {
                $table->text('reason')->nullable()->after('exercise_name');
            }
            if (!Schema::hasColumn('client_app_requests', 'is_read')) {
                $table->boolean('is_read')->default(false)->after('status');
            }
            if (!Schema::hasColumn('client_app_requests', 'workout_ref')) {
                $table->string('workout_ref')->nullable()->after('is_read');
            }
            if (!Schema::hasColumn('client_app_requests', 'meal_name')) {
                $table->string('meal_name')->nullable()->after('workout_ref');
            }
        });
    }

    public function down(): void
    {
        Schema::table('client_app_requests', function (Blueprint $table) {
            foreach (['exercise_name', 'reason', 'is_read', 'workout_ref', 'meal_name'] as $col) {
                if (Schema::hasColumn('client_app_requests', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
