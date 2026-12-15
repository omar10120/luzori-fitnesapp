<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resistance_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('resistance_keys', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('value')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        $now = now();

        DB::table('resistance_categories')->insert([
            ['name' => 'Resistance Program', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Home', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Male', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Female', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Body Weight', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('resistance_keys')->insert([
            [
                'name' => 'Sets',
                'value' => 'The totals required of you for each muscle',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Reps',
                'value' => 'The equipment required of you in one set',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'RPE',
                'value' => "Ok, what does 10, 9, 8, or 7 mean?\n9 means 90% of your effort in exercise means you dont do the last rep\n8 means 80% of your effort in exercise means leaving your equipment\nHow will it benefit you when you exercise with this system?\nYour recovery will be faster\nYou will not feel pain in your joints like before\nWhen recovery is faster, this means that the results will be faster",
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'REST',
                'value' => 'Rest time between groups',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('resistance_keys');
        Schema::dropIfExists('resistance_categories');
    }
};
