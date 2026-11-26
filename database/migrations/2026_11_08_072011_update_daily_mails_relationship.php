<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
         Schema::table('daily_mails', function (Blueprint $table) {
            // Add program_day_id
            $table->foreignId('program_day_id')->nullable()->after('id')->constrained('program_days')->onDelete('cascade');
            
            // Drop program_id if it exists (from the previous step)
            if (Schema::hasColumn('daily_mails', 'program_id')) {
                $table->dropForeign(['program_id']);
                $table->dropColumn('program_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daily_mails', function (Blueprint $table) {
            $table->dropForeign(['program_day_id']);
            $table->dropColumn('program_day_id');
            $table->foreignId('program_id')->nullable()->constrained('programs')->onDelete('cascade');
        });
    }
};
