<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProgramResource;
use App\Models\Program;
use App\Models\Diet;  
use App\Models\DailyMail; 
use App\Models\ProgramDay; // <-- Added
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProgramController extends Controller
{
    public function getList(Request $request)
    {
        $programs = Program::where('user_id', auth()->id());

        $perPage = config('constant.PER_PAGE_LIMIT');
        if ($request->filled('per_page') && is_numeric($request->per_page)) {
            if ((int) $request->per_page === -1) {
                $perPage = max($programs->count(), 1);
            } elseif ((int) $request->per_page > 0) {
                $perPage = (int) $request->per_page;
            }
        }

        $programs = $programs->orderByDesc('id')->paginate($perPage);
        $items = ProgramResource::collection($programs);

        return json_custom_response([
            'pagination' => json_pagination_response($items),
            'data' => $items,
        ]);
    }

    public function getDetail(Request $request)
    {
        $request->validate([
            'id' => ['required', 'integer'],
        ]);

        // Load the complete nested structure for the Program Detail
        $program = Program::with([
            'days.workout.workoutDay.workoutDayExercise.exercise', 
            'days.diet',                                           
            'days.dailyMails.diets'                                
        ])
        ->where('user_id', auth()->id())
        ->find($request->id);

        if (!$program) {
            return json_message_response(__('message.not_found_entry', ['name' => __('message.program')]), 404);
        }

        return json_custom_response([
            'data' => new ProgramResource($program),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        
        $days = $validated['days'] ?? [];
        unset($validated['days']);

        $program = DB::transaction(function () use ($validated, $days) {
            $program = Program::create([
                ...$validated,
                'user_id' => auth()->id(),
            ]);

            $expandedDays = [];

            // --- SMART AUTO-GENERATION LOGIC ---
            if ($program->frequency === 'daily' && count($days) > 0) {
                $dailyTemplate = $days[0];
                
                // Loop through every week in the program
                for ($w = 1; $w <= $program->duration_weeks; $w++) {
                    // Create 7 days for this week
                    for ($i = 1; $i <= 7; $i++) {
                        $newDay = $dailyTemplate;
                        $newDay['week_number'] = $w;
                        $newDay['day_of_week'] = $i;
                        $expandedDays[] = $newDay;
                    }
                }
                $days = $expandedDays;

            } elseif ($program->frequency === 'weekly' && count($days) > 0) {
                // Loop through every week in the program
                for ($w = 1; $w <= $program->duration_weeks; $w++) {
                    // Apply the weekly template to this week
                    foreach ($days as $weeklyDayTemplate) {
                        $newDay = $weeklyDayTemplate;
                        $newDay['week_number'] = $w;
                        $expandedDays[] = $newDay;
                    }
                }
                $days = $expandedDays;
            }
            // Note: 'custom' frequency skips this expansion and saves exactly what the app sent.

            // Loop through and save days + nested daily mails
            foreach ($days as $dayData) {
                $dailyMails = $dayData['daily_mails'] ?? [];
                unset($dayData['daily_mails']);

                $programDay = $program->days()->create($dayData);
                $this->handleDailyMails($programDay, $dailyMails);
            }

            return $program->load('days.dailyMails.diets');
        });

        return json_custom_response([
            'message' => __('message.save_form', ['form' => __('message.program')]),
            'data' => new ProgramResource($program),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer'],
            ...$this->rules(true),
        ]);

        $program = Program::where('user_id', auth()->id())->find($validated['id']);
        if (!$program) {
            return json_message_response(__('message.not_found_entry', ['name' => __('message.program')]), 404);
        }

        $daysWereProvided = array_key_exists('days', $validated);
        $days = $validated['days'] ?? [];
        unset($validated['id'], $validated['days']);

        $program = DB::transaction(function () use ($program, $validated, $days, $daysWereProvided) {
            $program->update($validated);

            if ($daysWereProvided) {
                $program->days()->delete();
                
                $expandedDays = [];
                // --- SMART AUTO-GENERATION LOGIC ---
                if ($program->frequency === 'daily' && count($days) > 0) {
                    $dailyTemplate = $days[0];
                    for ($w = 1; $w <= $program->duration_weeks; $w++) {
                        for ($i = 1; $i <= 7; $i++) {
                            $newDay = $dailyTemplate;
                            $newDay['week_number'] = $w;
                            $newDay['day_of_week'] = $i;
                            $expandedDays[] = $newDay;
                        }
                    }
                    $days = $expandedDays;
                } elseif ($program->frequency === 'weekly' && count($days) > 0) {
                    for ($w = 1; $w <= $program->duration_weeks; $w++) {
                        foreach ($days as $weeklyDayTemplate) {
                            $newDay = $weeklyDayTemplate;
                            $newDay['week_number'] = $w;
                            $expandedDays[] = $newDay;
                        }
                    }
                    $days = $expandedDays;
                }

                foreach ($days as $dayData) {
                    $dailyMails = $dayData['daily_mails'] ?? [];
                    unset($dayData['daily_mails']);

                    $programDay = $program->days()->create($dayData);
                    $this->handleDailyMails($programDay, $dailyMails);
                }
            }

            return $program->load('days.dailyMails.diets');
        });

        return json_custom_response([
            'message' => __('message.update_form', ['form' => __('message.program')]),
            'data' => new ProgramResource($program),
        ]);
    }
    public function destroy(Request $request)
    {
        $request->validate([
            'id' => ['required', 'integer'],
        ]);

        $program = Program::where('user_id', auth()->id())->find($request->id);
        if (!$program) {
            return json_message_response(__('message.not_found_entry', ['name' => __('message.program')]), 404);
        }

        $program->delete();

        return json_message_response(__('message.delete_form', ['form' => __('message.program')]));
    }

        private function rules(bool $updating = false): array
    {
        $required = $updating ? 'sometimes' : 'required';

        return [
            'name' => [$required, 'string', 'max:255'],
            'objective' => ['sometimes', 'nullable', 'string', 'max:255'],
            'duration_weeks' => ['sometimes', 'integer', 'min:1'],
            'is_recurring' => ['sometimes', 'boolean'],
            'frequency' => ['sometimes', 'in:daily,weekly,custom'],
            'start_date' => ['sometimes', 'date'],
            'days' => [$updating ? 'sometimes' : 'required', 'array'],
            
            'days.*' => ['array:week_number,day_of_week,specific_date,type,workout_id,diet_id,water_goal_ml,steps_goal,daily_mails'],
            
            'days.*.week_number' => ['nullable', 'integer', 'min:1'],
            'days.*.day_of_week' => ['nullable', 'integer', 'between:1,7'],
            'days.*.specific_date' => ['nullable', 'date'],
            'days.*.type' => ['required', 'in:workout,cardio,rest'],
            'days.*.workout_id' => ['nullable', 'integer', 'exists:workouts,id'],
            'days.*.diet_id' => ['nullable', 'integer', 'exists:diets,id'],
            'days.*.water_goal_ml' => ['nullable', 'integer', 'min:0'],
            'days.*.steps_goal' => ['nullable', 'integer', 'min:0'],

            // --- RULES FOR NESTED DAILY MAILS (Inside Days) ---
            'days.*.daily_mails' => ['sometimes', 'array'],
            'days.*.daily_mails.*.title' => ['required', 'string', 'max:255'],
            'days.*.daily_mails.*.time' => ['required', 'date_format:H:i'],
            'days.*.daily_mails.*.diet_ids' => ['sometimes', 'array'],
            'days.*.daily_mails.*.diet_ids.*' => ['integer', 'exists:diets,id'],
            
            // Rules for creating new diets inside the program API
            'days.*.daily_mails.*.new_diets' => ['sometimes', 'array'],
            'days.*.daily_mails.*.new_diets.*.title' => ['required', 'string', 'max:255'],
            'days.*.daily_mails.*.new_diets.*.calories' => ['nullable', 'numeric'],
            'days.*.daily_mails.*.new_diets.*.protein' => ['nullable', 'numeric'],
            'days.*.daily_mails.*.new_diets.*.carbs' => ['nullable', 'numeric'],
            'days.*.daily_mails.*.new_diets.*.fat' => ['nullable', 'numeric'],
            'days.*.daily_mails.*.new_diets.*.description' => ['nullable', 'string'],
            'days.*.daily_mails.*.new_diets.*.ingredients' => ['nullable', 'string'],
        ];
    }

    public function getDayDetail(Request $request)
    {
        $request->validate([
            'program_id' => ['required', 'integer', 'exists:programs,id'],
            'date' => ['required', 'date_format:Y-m-d'],
        ]);

        $program = Program::where('user_id', auth()->id())->find($request->program_id);
        if (!$program) {
            return json_message_response(__('message.not_found_entry', ['name' => __('message.program')]), 404);
        }

        $targetDate = \Carbon\Carbon::parse($request->date);
        
        // 1. Calculate the Week Number
        $weekNumber = 1;
        if ($program->start_date) {
            $startDate = \Carbon\Carbon::parse($program->start_date);
            if ($targetDate->greaterThanOrEqualTo($startDate)) {
                $weekNumber = floor($startDate->diffInDays($targetDate) / 7) + 1;
            }
        }

        // 2. Find the specific day
        $query = $program->days();

        if ($program->is_recurring) {
            // For weekly recurring (1 = Monday, 7 = Sunday)
            $query->where('week_number', $weekNumber)
                  ->where('day_of_week', $targetDate->dayOfWeekIso);
        } else {
            // For custom non-recurring dates
            $query->where('specific_date', $request->date);
        }

        $programDay = $query->first();

        if (!$programDay) {
            return json_custom_response([
                'message' => 'No scheduled activity for this day.',
                'data' => null
            ]);
        }

        // Load the workout, diet, AND the daily mails for this specific day
        $programDay->load([
            'workout.workoutDay.workoutDayExercise.exercise', 
            'diet',
            'dailyMails.diets' // <-- Load daily mails here
        ]);

        return json_custom_response([
            'data' => new \App\Http\Resources\ProgramDayResource($programDay),
        ]);
    }

    private function handleDailyMails(ProgramDay $programDay, array $dailyMails): void
    {
        foreach ($dailyMails as $mailData) {
            $dietIds = $mailData['diet_ids'] ?? [];

            // 1. Create new diets if provided in the payload
            if (!empty($mailData['new_diets'])) {
                foreach ($mailData['new_diets'] as $newDietData) {
                    $newDiet = Diet::create([
                        'user_id'     => auth()->id(),
                        'title'       => $newDietData['title'],
                        'slug'        => \Illuminate\Support\Str::slug($newDietData['title']) . '-' . auth()->id() . '-' . time(),
                        'calories'    => $newDietData['calories'] ?? null,
                        'protein'     => $newDietData['protein'] ?? null,
                        'carbs'       => $newDietData['carbs'] ?? null,
                        'fat'         => $newDietData['fat'] ?? null,
                        'description' => $newDietData['description'] ?? null,
                        'ingredients' => $newDietData['ingredients'] ?? null,
                        'status'      => 'active',
                        'visibility'  => 'private',
                    ]);
                    $dietIds[] = $newDiet->id;
                }
            }

            // 2. Security Check: Ensure all diet IDs exist and belong to user/admin
            if (!empty($dietIds)) {
                $validCount = Diet::whereIn('id', $dietIds)
                    ->where(function ($q) {
                        $q->whereNull('user_id')->orWhere('user_id', auth()->id());
                    })->count();

                if ($validCount !== count($dietIds)) {
                    throw new \Exception('One or more diets are invalid or do not belong to you.');
                }
            }

            // 3. Create the Daily Mail linked to the specific Program Day
            $dailyMail = $programDay->dailyMails()->create([
                'user_id' => auth()->id(),
                'title'   => $mailData['title'],
                'time'    => $mailData['time'],
                'status'  => true
            ]);

            // 4. Attach the Diets
            if (!empty($dietIds)) {
                $dailyMail->diets()->sync($dietIds);
            }
        }
    }
}