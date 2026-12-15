<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('check_in_forms', function (Blueprint $table) {
            if (!Schema::hasColumn('check_in_forms', 'check_in_type_id')) {
                $table->foreignId('check_in_type_id')->nullable()->after('language')->constrained('check_in_types')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('check_in_forms', function (Blueprint $table) {
            if (Schema::hasColumn('check_in_forms', 'check_in_type_id')) {
                $table->dropConstrainedForeignId('check_in_type_id');
            }
        });
    }
};
