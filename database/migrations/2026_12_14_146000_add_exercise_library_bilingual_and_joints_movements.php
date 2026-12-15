<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('body_parts', function (Blueprint $table) {
            if (!Schema::hasColumn('body_parts', 'name_ar')) {
                $table->string('name_ar')->nullable()->after('title');
            }
            if (!Schema::hasColumn('body_parts', 'name_en')) {
                $table->string('name_en')->nullable()->after('name_ar');
            }
        });

        foreach (DB::table('body_parts')->orderBy('id')->get() as $row) {
            $updates = [];
            if (empty($row->name_en) && !empty($row->title)) {
                $updates['name_en'] = $row->title;
            }
            if (empty($row->name_ar) && !empty($row->title)) {
                $updates['name_ar'] = $row->title;
            }
            if ($updates) {
                DB::table('body_parts')->where('id', $row->id)->update($updates);
            }
        }

        Schema::table('workout_types', function (Blueprint $table) {
            if (!Schema::hasColumn('workout_types', 'name_ar')) {
                $table->string('name_ar')->nullable()->after('title');
            }
            if (!Schema::hasColumn('workout_types', 'name_en')) {
                $table->string('name_en')->nullable()->after('name_ar');
            }
        });

        foreach (DB::table('workout_types')->orderBy('id')->get() as $row) {
            $updates = [];
            if (empty($row->name_en) && !empty($row->title)) {
                $updates['name_en'] = $row->title;
            }
            if (empty($row->name_ar) && !empty($row->title)) {
                $updates['name_ar'] = $row->title;
            }
            if ($updates) {
                DB::table('workout_types')->where('id', $row->id)->update($updates);
            }
        }

        Schema::create('exercise_joints', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('exercise_movements', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::table('video_galleries', function (Blueprint $table) {
            if (!Schema::hasColumn('video_galleries', 'joint_ids')) {
                $table->json('joint_ids')->nullable()->after('injury_ids');
            }
            if (!Schema::hasColumn('video_galleries', 'movement_ids')) {
                $table->json('movement_ids')->nullable()->after('joint_ids');
            }
        });
    }

    public function down(): void
    {
        Schema::table('video_galleries', function (Blueprint $table) {
            foreach (['joint_ids', 'movement_ids'] as $col) {
                if (Schema::hasColumn('video_galleries', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('exercise_movements');
        Schema::dropIfExists('exercise_joints');

        Schema::table('workout_types', function (Blueprint $table) {
            foreach (['name_ar', 'name_en'] as $col) {
                if (Schema::hasColumn('workout_types', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('body_parts', function (Blueprint $table) {
            foreach (['name_ar', 'name_en'] as $col) {
                if (Schema::hasColumn('body_parts', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
