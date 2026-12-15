<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'note')) {
                $table->text('note')->nullable()->after('display_name');
            }
            if (!Schema::hasColumn('users', 'created_by')) {
                $table->foreignId('created_by')->nullable()->after('client_type_id')->constrained('users')->nullOnDelete();
            }
        });

        Schema::create('client_follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('contact_method')->nullable(); // call|whatsapp|sms|email|other
            $table->string('status')->default('waiting'); // waiting|contacted|done|cancelled
            $table->timestamp('last_contact_at')->nullable();
            $table->string('mobile_device')->nullable();
            $table->unsignedInteger('minutes')->nullable();
            $table->text('note')->nullable();
            $table->foreignId('agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('client_calls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('note')->nullable();
            $table->timestamp('call_date')->nullable();
            $table->unsignedInteger('minutes')->nullable();
            $table->string('sections')->nullable();
            $table->foreignId('agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('client_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('contact_method')->nullable();
            $table->timestamp('contact_date')->nullable();
            $table->string('status')->nullable();
            $table->string('mobile_device')->nullable();
            $table->unsignedInteger('minutes')->nullable();
            $table->text('note')->nullable();
            $table->foreignId('agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_notes');
        Schema::dropIfExists('client_calls');
        Schema::dropIfExists('client_follow_ups');

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'created_by')) {
                $table->dropConstrainedForeignId('created_by');
            }
            if (Schema::hasColumn('users', 'note')) {
                $table->dropColumn('note');
            }
        });
    }
};
