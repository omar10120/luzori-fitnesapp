<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('check_in_labels', function (Blueprint $table) {
            if (!Schema::hasColumn('check_in_labels', 'color')) {
                $table->string('color', 20)->default('#FACC15')->after('name_en');
            }
            if (!Schema::hasColumn('check_in_labels', 'name')) {
                $table->string('name')->nullable()->after('id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('check_in_labels', function (Blueprint $table) {
            if (Schema::hasColumn('check_in_labels', 'color')) {
                $table->dropColumn('color');
            }
            if (Schema::hasColumn('check_in_labels', 'name')) {
                $table->dropColumn('name');
            }
        });
    }
};
