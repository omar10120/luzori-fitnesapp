<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('check_in_questions', function (Blueprint $table) {
            if (!Schema::hasColumn('check_in_questions', 'slug')) {
                $table->string('slug')->nullable()->after('title');
            }
        });
    }

    public function down(): void
    {
        Schema::table('check_in_questions', function (Blueprint $table) {
            if (Schema::hasColumn('check_in_questions', 'slug')) {
                $table->dropColumn('slug');
            }
        });
    }
};
