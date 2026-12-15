<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mobility_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::table('workouts', function (Blueprint $table) {
            if (!Schema::hasColumn('workouts', 'mobility_category_id')) {
                $table->unsignedBigInteger('mobility_category_id')->nullable()->after('fitness_category_id');
                $table->foreign('mobility_category_id')->references('id')->on('mobility_categories')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('workouts', function (Blueprint $table) {
            if (Schema::hasColumn('workouts', 'mobility_category_id')) {
                $table->dropForeign(['mobility_category_id']);
                $table->dropColumn('mobility_category_id');
            }
        });

        Schema::dropIfExists('mobility_categories');
    }
};
