<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workouts', function (Blueprint $table) {
            if (!Schema::hasColumn('workouts', 'duration_days')) {
                $table->unsignedInteger('duration_days')->nullable()->after('plan_type');
            }
        });

        Schema::create('plan_end_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('plan_type');
            $table->unsignedBigInteger('plan_id');
            $table->unsignedBigInteger('check_in_id')->nullable();
            $table->unsignedBigInteger('schedule_id')->nullable();
            $table->string('status')->default('upcoming');
            $table->date('ends_at')->nullable();
            $table->timestamp('notified_at')->nullable();
            $table->timestamp('email_sent_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index(['plan_type', 'plan_id']);
            $table->index(['status', 'ends_at']);
            $table->unique(['plan_type', 'plan_id', 'user_id'], 'plan_end_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_end_requests');
        Schema::table('workouts', function (Blueprint $table) {
            if (Schema::hasColumn('workouts', 'duration_days')) {
                $table->dropColumn('duration_days');
            }
        });
    }
};
