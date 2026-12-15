<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_medical_cases', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->boolean('added_to_whatsapp')->default(false);
            $table->text('note')->nullable();
            $table->longText('doctor_note')->nullable();
            $table->date('reassessment_date')->nullable();
            $table->string('drugs')->nullable();
            $table->json('diseases')->nullable();
            $table->text('medical_tests')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index('user_id');
        });

        Schema::table('client_injuries', function (Blueprint $table) {
            if (!Schema::hasColumn('client_injuries', 'prevented_movements')) {
                $table->json('prevented_movements')->nullable()->after('injure_id');
            }
            if (!Schema::hasColumn('client_injuries', 'team_notes')) {
                $table->text('team_notes')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('client_injuries', 'doctor_notes')) {
                $table->longText('doctor_notes')->nullable()->after('team_notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('client_injuries', function (Blueprint $table) {
            foreach (['prevented_movements', 'team_notes', 'doctor_notes'] as $col) {
                if (Schema::hasColumn('client_injuries', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
        Schema::dropIfExists('client_medical_cases');
    }
};
