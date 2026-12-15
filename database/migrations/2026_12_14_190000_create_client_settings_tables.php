<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('color', 20)->default('#FACC15');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('client_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('call_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('reminder_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('color', 20)->default('#FACC15');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('client_app_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('request_type'); // workout|diet
            $table->string('status')->default('pending');
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::table('client_reminders', function (Blueprint $table) {
            if (!Schema::hasColumn('client_reminders', 'reminder_type_id')) {
                $table->foreignId('reminder_type_id')->nullable()->after('schedule_type')->constrained('reminder_types')->nullOnDelete();
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'client_group_id')) {
                $table->foreignId('client_group_id')->nullable()->after('user_type')->constrained('client_groups')->nullOnDelete();
            }
            if (!Schema::hasColumn('users', 'client_type_id')) {
                $table->foreignId('client_type_id')->nullable()->after('client_group_id')->constrained('client_types')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'client_type_id')) {
                $table->dropConstrainedForeignId('client_type_id');
            }
            if (Schema::hasColumn('users', 'client_group_id')) {
                $table->dropConstrainedForeignId('client_group_id');
            }
        });
        Schema::table('client_reminders', function (Blueprint $table) {
            if (Schema::hasColumn('client_reminders', 'reminder_type_id')) {
                $table->dropConstrainedForeignId('reminder_type_id');
            }
        });
        Schema::dropIfExists('client_app_requests');
        Schema::dropIfExists('reminder_types');
        Schema::dropIfExists('call_types');
        Schema::dropIfExists('client_types');
        Schema::dropIfExists('client_groups');
    }
};
