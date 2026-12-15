<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('injures', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('client_injuries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('injure_id');
            $table->date('reassessment_date')->nullable();
            $table->string('reassessment_status')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('injure_id')->references('id')->on('injures')->cascadeOnDelete();
            $table->index(['user_id', 'injure_id']);
        });

        Schema::table('video_galleries', function (Blueprint $table) {
            if (!Schema::hasColumn('video_galleries', 'injury_ids')) {
                $table->json('injury_ids')->nullable()->after('workout_type_ids');
            }
        });
    }

    public function down(): void
    {
        Schema::table('video_galleries', function (Blueprint $table) {
            if (Schema::hasColumn('video_galleries', 'injury_ids')) {
                $table->dropColumn('injury_ids');
            }
        });

        Schema::dropIfExists('client_injuries');
        Schema::dropIfExists('injures');
    }
};
