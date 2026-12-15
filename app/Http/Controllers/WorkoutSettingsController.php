<?php

namespace App\Http\Controllers;

use App\Helpers\AuthHelper;
use App\Models\Setting;
use Illuminate\Http\Request;

class WorkoutSettingsController extends Controller
{
    public static function defaults(): array
    {
        return [
            'default_reps_type' => SettingData('workout_settings', 'default_reps_type') ?: 'reps_range',
            'default_fitness_reps_type' => SettingData('workout_settings', 'default_fitness_reps_type') ?: 'all',
        ];
    }

    public static function repsTypeOptions(string $for = 'resistance'): array
    {
        if ($for === 'fitness') {
            return [
                'all' => __('message.all'),
                'reps_range' => __('message.reps_range'),
                'time' => __('message.time'),
                'zone' => __('message.zone'),
            ];
        }

        return [
            'all' => __('message.all'),
            'reps_range' => __('message.reps_range'),
            'rpe' => __('message.rpe'),
            'time' => __('message.time'),
            'cardio' => __('message.cardio'),
        ];
    }

    public function index()
    {
        $pageTitle = __('message.workout_settings');
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('workout-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $settings = self::defaults();
        $repsTypes = self::repsTypeOptions('resistance');
        $fitnessRepsTypes = self::repsTypeOptions('fitness');

        return view('workout.settings', compact('pageTitle', 'auth_user', 'settings', 'repsTypes', 'fitnessRepsTypes'));
    }

    public function update(Request $request)
    {
        if (!auth()->user()->can('workout-edit') && !auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $data = $request->validate([
            'default_reps_type' => 'required|in:all,reps_range,rpe,time,cardio',
            'default_fitness_reps_type' => 'required|in:all,reps_range,time,zone',
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['type' => 'workout_settings', 'key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->route('workout-settings.index')
            ->withSuccess(__('message.update_form', ['form' => __('message.workout_settings')]));
    }
}
