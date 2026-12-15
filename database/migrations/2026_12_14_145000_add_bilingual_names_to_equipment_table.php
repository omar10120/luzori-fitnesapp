<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            if (!Schema::hasColumn('equipment', 'name_ar')) {
                $table->string('name_ar')->nullable()->after('title');
            }
            if (!Schema::hasColumn('equipment', 'name_en')) {
                $table->string('name_en')->nullable()->after('name_ar');
            }
        });

        foreach (DB::table('equipment')->orderBy('id')->get() as $row) {
            $updates = [];
            if (empty($row->name_en) && !empty($row->title)) {
                $updates['name_en'] = $row->title;
            }
            if (empty($row->name_ar) && !empty($row->title)) {
                $updates['name_ar'] = $row->title;
            }
            if ($updates) {
                DB::table('equipment')->where('id', $row->id)->update($updates);
            }
        }
    }

    public function down(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            foreach (['name_ar', 'name_en'] as $col) {
                if (Schema::hasColumn('equipment', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
