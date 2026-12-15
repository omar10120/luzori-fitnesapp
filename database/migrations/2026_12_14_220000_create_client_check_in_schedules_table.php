<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_check_in_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('check_in_id')->constrained('check_ins')->cascadeOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('upcoming'); // upcoming|submitted|unsubmitted|cancelled
            $table->timestamp('due_at')->nullable();
            $table->timestamp('next_check_in_at')->nullable();
            $table->timestamp('send_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->text('team_note')->nullable();
            $table->text('note')->nullable();
            $table->foreignId('label_id')->nullable()->constrained('check_in_labels')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'due_at']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_check_in_schedules');
    }
};
