<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('check_in_types', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar')->nullable();
            $table->string('name_en')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('check_in_labels', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar')->nullable();
            $table->string('name_en')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('check_in_questions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('question_type')->default('text');
            $table->json('options')->nullable();
            $table->string('language')->default('en');
            $table->foreignId('label_id')->nullable()->constrained('check_in_labels')->nullOnDelete();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('check_in_forms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('language')->default('en');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('check_in_form_question', function (Blueprint $table) {
            $table->id();
            $table->foreignId('check_in_form_id')->constrained('check_in_forms')->cascadeOnDelete();
            $table->foreignId('check_in_question_id')->constrained('check_in_questions')->cascadeOnDelete();
            $table->unsignedInteger('sequence')->default(0);
        });

        Schema::create('check_ins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('request_every_days')->default(1);
            $table->unsignedBigInteger('related_program_id')->nullable();
            $table->string('language')->default('en');
            $table->foreignId('check_in_type_id')->nullable()->constrained('check_in_types')->nullOnDelete();
            $table->foreignId('next_assessment_id')->nullable()->constrained('check_ins')->nullOnDelete();
            $table->boolean('send_automatic')->default(false);
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('check_in_check_in_form', function (Blueprint $table) {
            $table->id();
            $table->foreignId('check_in_id')->constrained('check_ins')->cascadeOnDelete();
            $table->foreignId('check_in_form_id')->constrained('check_in_forms')->cascadeOnDelete();
        });

        Schema::create('check_in_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('check_in_id')->nullable()->constrained('check_ins')->nullOnDelete();
            $table->foreignId('check_in_form_id')->nullable()->constrained('check_in_forms')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('question_id')->nullable()->constrained('check_in_questions')->nullOnDelete();
            $table->text('answer')->nullable();
            $table->string('status')->default('submitted');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('check_in_answers');
        Schema::dropIfExists('check_in_check_in_form');
        Schema::dropIfExists('check_ins');
        Schema::dropIfExists('check_in_form_question');
        Schema::dropIfExists('check_in_forms');
        Schema::dropIfExists('check_in_questions');
        Schema::dropIfExists('check_in_labels');
        Schema::dropIfExists('check_in_types');
    }
};
