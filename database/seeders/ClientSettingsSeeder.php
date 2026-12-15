<?php

namespace Database\Seeders;

use App\Models\CallType;
use App\Models\ClientType;
use App\Models\ReminderType;
use Illuminate\Database\Seeder;

class ClientSettingsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Diet', 'Workout', 'Injury', 'Follow up'] as $name) {
            CallType::firstOrCreate(['name' => $name], ['status' => 'active']);
        }

        foreach (['Online', 'Offline', 'Online + Offline'] as $name) {
            ClientType::firstOrCreate(['name' => $name], ['status' => 'active']);
        }

        foreach ([
            ['name' => 'Call', 'color' => '#3B82F6'],
            ['name' => 'Follow up', 'color' => '#FACC15'],
            ['name' => 'Meeting', 'color' => '#22C55E'],
        ] as $row) {
            ReminderType::firstOrCreate(['name' => $row['name']], ['color' => $row['color'], 'status' => 'active']);
        }
    }
}
