<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resistance_techniques', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('has_value')->default(false);
            $table->string('status')->default('active');
            $table->timestamps();
        });

        $now = now();
        DB::table('resistance_techniques')->insert([
            ['name' => 'Tri-Set', 'description' => null, 'has_value' => 0, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Super Sets', 'description' => null, 'has_value' => 0, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'REST PAUSE', 'description' => null, 'has_value' => 0, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'PAUSE', 'description' => null, 'has_value' => 0, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
        ]);

        Schema::table('workout_day_sections', function (Blueprint $table) {
            if (!Schema::hasColumn('workout_day_sections', 'resistance_technique_id')) {
                $table->unsignedBigInteger('resistance_technique_id')->nullable()->after('technique');
                $table->foreign('resistance_technique_id')->references('id')->on('resistance_techniques')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('workout_day_sections', function (Blueprint $table) {
            if (Schema::hasColumn('workout_day_sections', 'resistance_technique_id')) {
                $table->dropForeign(['resistance_technique_id']);
                $table->dropColumn('resistance_technique_id');
            }
        });

        Schema::dropIfExists('resistance_techniques');
    }
};
