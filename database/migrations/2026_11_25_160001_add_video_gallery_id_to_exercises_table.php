<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exercises', function (Blueprint $table) {
            $table->unsignedBigInteger('video_gallery_id')->nullable()->after('video_url');
            $table->foreign('video_gallery_id')->references('id')->on('video_galleries')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('exercises', function (Blueprint $table) {
            $table->dropForeign(['video_gallery_id']);
            $table->dropColumn('video_gallery_id');
        });
    }
};
