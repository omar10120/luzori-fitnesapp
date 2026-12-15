<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WorkoutSectionController extends Controller
{
    protected array $sections = [
        'workout-settings' => 'workout_settings',
    ];

    public function show(string $section)
    {
        if (!array_key_exists($section, $this->sections)) {
            abort(404);
        }

        $titleKey = $this->sections[$section];
        $pageTitle = __('message.'.$titleKey);

        return view('workout.section-placeholder', compact('pageTitle', 'section', 'titleKey'));
    }
}
