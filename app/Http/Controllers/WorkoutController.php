<?php

namespace App\Http\Controllers;

use App\DataTables\WorkoutDataTable;
use App\Helpers\AuthHelper;
use App\Http\Requests\WorkoutRequest;
use App\Models\AssignWorkout;
use App\Models\BodyPart;
use App\Models\Equipment;
use App\Models\Exercise;
use App\Models\ExerciseJoint;
use App\Models\FitnessCategory;
use App\Models\Injure;
use App\Models\MobilityCategory;
use App\Models\ResistanceTechnique;
use App\Models\User;
use App\Models\VideoGallery;
use App\Models\Workout;
use App\Models\WorkoutDay;
use App\Models\WorkoutDayExercise;
use App\Models\WorkoutDaySection;
use App\Models\WorkoutType;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WorkoutController extends Controller
{
    public function index(WorkoutDataTable $dataTable)
    {
        return $this->plansIndex($dataTable, 'resistance');
    }

    public function fitnessIndex(WorkoutDataTable $dataTable)
    {
        return $this->plansIndex($dataTable, 'fitness');
    }

    public function mobilityIndex(WorkoutDataTable $dataTable)
    {
        return $this->plansIndex($dataTable, 'mobility');
    }

    protected function plansIndex(WorkoutDataTable $dataTable, string $planType)
    {
        $pageTitle = match ($planType) {
            'fitness' => __('message.fitness_plans'),
            'mobility' => __('message.mobility_plans'),
            default => __('message.resistance_plans'),
        };
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('workout-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }
        $assets = ['data-table'];
        $createRoute = match ($planType) {
            'fitness' => route('fitness-plan.create'),
            'mobility' => route('mobility-plan.create'),
            default => route('workout.create'),
        };
        $headerAction = $auth_user->can('workout-add')
            ? '<a href="'.$createRoute.'" class="btn btn-sm btn-dark" role="button">+ '.__('message.create').'</a>'
            : '';

        $categories = match ($planType) {
            'fitness' => FitnessCategory::active()->orderBy('name')->pluck('name', 'id'),
            'mobility' => MobilityCategory::active()->orderBy('name')->pluck('name', 'id'),
            default => collect(),
        };
        $clients = User::where('user_type', 'user')->orderBy('display_name')->pluck('display_name', 'id');
        $filterAction = match ($planType) {
            'fitness' => route('fitness-plan.index'),
            'mobility' => route('mobility-plan.index'),
            default => route('workout.index'),
        };
        $include_filter_file = view('workout.filters', compact('planType', 'categories', 'clients', 'filterAction'))->render();

        return $dataTable->with('plan_type', $planType)
            ->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction', 'include_filter_file'));
    }

    public function create(Request $request)
    {
        return $this->plansCreate($request, 'resistance');
    }

    public function fitnessCreate(Request $request)
    {
        return $this->plansCreate($request, 'fitness');
    }

    public function mobilityCreate(Request $request)
    {
        return $this->plansCreate($request, 'mobility');
    }

    protected function plansCreate(Request $request, string $planType)
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = match ($planType) {
            'fitness' => __('message.add_form_title', ['form' => __('message.fitness_plans')]),
            'mobility' => __('message.create_mobility_plan'),
            default => __('message.add_form_title', ['form' => __('message.resistance_plans')]),
        };
        $prefillUserId = $request->get('user_id');
        $weeksData = $this->defaultWeeks($planType);
        $filterOptions = $this->exerciseFilterOptions();
        $techniques = $this->techniqueOptions();
        $fitnessCategories = FitnessCategory::active()->orderBy('name')->pluck('name', 'id');
        $mobilityCategories = MobilityCategory::active()->orderBy('name')->pluck('name', 'id');
        $repsTypeOptions = WorkoutSettingsController::repsTypeOptions($planType === 'fitness' ? 'fitness' : 'resistance');

        return view('workout.form', compact('pageTitle', 'prefillUserId', 'weeksData', 'filterOptions', 'techniques', 'planType', 'fitnessCategories', 'mobilityCategories', 'repsTypeOptions'));
    }

    public function store(WorkoutRequest $request)
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $userId = $request->user_id ?: null;
        if ($userId && packageProgramLimitReached('workout', $userId)) {
            return redirect()->back()->withInput()->withErrors(__('message.package_limit_reached', ['form' => __('message.workout')]));
        }

        $planType = $request->input('plan_type', 'resistance');

        DB::transaction(function () use ($request) {
            $workout = Workout::create($this->workoutAttributes($request));
            if ($request->hasFile('workout_image')) {
                storeMediaFile($workout, $request->file('workout_image'), 'workout_image');
            }
            $this->syncWeeks($workout, $this->decodeWeeks($request));
            $this->syncAssignWorkout($workout);
        });

        $route = $this->indexRouteForPlan($planType);

        return redirect()->route($route)->withSuccess(__('message.save_form', ['form' => __('message.workout')]));
    }

    public function fitnessEdit($id)
    {
        return $this->plansEdit($id, 'fitness');
    }

    public function mobilityEdit($id)
    {
        return $this->plansEdit($id, 'mobility');
    }

    public function edit($id)
    {
        $workout = Workout::findOrFail($id);
        $planType = $workout->plan_type ?: 'resistance';
        if ($planType === 'fitness') {
            return redirect()->route('fitness-plan.edit', $id);
        }
        if ($planType === 'mobility') {
            return redirect()->route('mobility-plan.edit', $id);
        }

        return $this->plansEdit($id, 'resistance');
    }

    protected function plansEdit($id, string $expectedType)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $data = Workout::with([
            'workoutDay.sections.exercises.exercise',
            'workoutDay.sections.exercises.videoGallery',
            'workoutDay.workoutDayExercise.exercise',
            'workoutDay.workoutDayExercise.videoGallery',
            'customer',
            'level',
            'workouttype',
            'fitnessCategory',
            'mobilityCategory',
        ])->findOrFail($id);

        $planType = $data->plan_type ?: 'resistance';
        if ($expectedType !== 'resistance' && $planType !== $expectedType) {
            abort(404);
        }

        $formLabel = match ($planType) {
            'fitness' => __('message.fitness_plans'),
            'mobility' => __('message.mobility_plans'),
            default => __('message.resistance_plans'),
        };
        $pageTitle = __('message.update_form_title', ['form' => $formLabel]);
        $weeksData = $this->weeksPayload($data);
        $prefillUserId = null;
        $filterOptions = $this->exerciseFilterOptions();
        $techniques = $this->techniqueOptions();
        $fitnessCategories = FitnessCategory::active()->orderBy('name')->pluck('name', 'id');
        $mobilityCategories = MobilityCategory::active()->orderBy('name')->pluck('name', 'id');
        $repsTypeOptions = WorkoutSettingsController::repsTypeOptions($planType === 'fitness' ? 'fitness' : 'resistance');

        return view('workout.form', compact('data', 'id', 'pageTitle', 'weeksData', 'prefillUserId', 'filterOptions', 'techniques', 'planType', 'fitnessCategories', 'mobilityCategories', 'repsTypeOptions'));
    }

    public function update(WorkoutRequest $request, $id)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $workout = Workout::findOrFail($id);
        $planType = $request->input('plan_type', $workout->plan_type ?: 'resistance');

        DB::transaction(function () use ($request, $workout) {
            $workout->fill($this->workoutAttributes($request))->save();
            if ($request->hasFile('workout_image')) {
                $workout->clearMediaCollection('workout_image');
                $workout->addMediaFromRequest('workout_image')->toMediaCollection('workout_image');
            }
            $this->syncWeeks($workout, $this->decodeWeeks($request));
            $this->syncAssignWorkout($workout);
        });

        return redirect()->route($this->indexRouteForPlan($planType))
            ->withSuccess(__('message.update_form', ['form' => __('message.workout')]));
    }

    protected function indexRouteForPlan(string $planType): string
    {
        return match ($planType) {
            'fitness' => 'fitness-plan.index',
            'mobility' => 'mobility-plan.index',
            default => 'workout.index',
        };
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('workout-delete')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $workout = Workout::findOrFail($id);
        $workout->delete();
        $message = __('message.delete_form', ['form' => __('message.workout')]);

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->with('success', $message);
    }

    public function duplicate($id)
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $source = Workout::with([
            'workoutDay.sections.exercises.exercise',
            'workoutDay.sections.exercises.videoGallery',
            'workoutDay.workoutDayExercise.exercise',
            'workoutDay.workoutDayExercise.videoGallery',
            'level',
            'workouttype',
        ])->findOrFail($id);
        $pageTitle = __('message.duplicate').' — '.$source->title;
        $data = $source->replicate(['slug', 'user_id']);
        $data->user_id = null;
        $data->visibility = 'public';
        $data->title = $source->title.' ('.__('message.duplicate').')';
        $weeksData = $this->weeksPayload($source);
        $filterOptions = $this->exerciseFilterOptions();
        $techniques = $this->techniqueOptions();
        $planType = $source->plan_type ?: 'resistance';
        $fitnessCategories = FitnessCategory::active()->orderBy('name')->pluck('name', 'id');
        $mobilityCategories = MobilityCategory::active()->orderBy('name')->pluck('name', 'id');
        $repsTypeOptions = WorkoutSettingsController::repsTypeOptions($planType === 'fitness' ? 'fitness' : 'resistance');
        $prefillUserId = null;
        $id = null;

        return view('workout.form', compact('data', 'id', 'pageTitle', 'weeksData', 'prefillUserId', 'filterOptions', 'techniques', 'planType', 'fitnessCategories', 'mobilityCategories', 'repsTypeOptions'));
    }

    public function pdf($id)
    {
        if (!auth()->user()->can('workout-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $workout = Workout::with([
            'workoutDay.sections.exercises.exercise.media',
            'workoutDay.sections.exercises.videoGallery.media',
            'workoutDay.workoutDayExercise.exercise.media',
            'workoutDay.workoutDayExercise.videoGallery.media',
            'customer',
            'level',
            'workouttype',
        ])->findOrFail($id);

        $settings = appSettingData('get');
        $brandName = $settings->site_name ?: 'Train7';
        $logoData = null;
        $logoMedia = $settings ? $settings->getFirstMedia('site_logo') : null;
        if ($logoMedia && file_exists($logoMedia->getPath())) {
            $mime = $logoMedia->mime_type ?: 'image/png';
            $logoData = 'data:'.$mime.';base64,'.base64_encode(file_get_contents($logoMedia->getPath()));
        } elseif (file_exists(public_path('images/logo.png'))) {
            $logoData = 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/logo.png')));
        }

        $pdf = Pdf::loadView('workout.pdf', compact('workout', 'brandName', 'logoData'))
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true)
            ->setOption('isHtml5ParserEnabled', true);
        $filename = 'workout-'.$workout->id.'-'.str_replace(' ', '-', $workout->title).'.pdf';

        return $pdf->download($filename);
    }

    public function exerciseGalleryJson(Request $request)
    {
        $bodyparts = BodyPart::all()->mapWithKeys(fn ($b) => [$b->id => $b->display_name]);
        $equipments = Equipment::all()->mapWithKeys(fn ($e) => [$e->id => $e->display_name]);
        $types = WorkoutType::all()->mapWithKeys(fn ($t) => [$t->id => $t->display_name]);

        $query = VideoGallery::with('sourceExercise')->latest();

        if ($search = trim((string) $request->get('q', ''))) {
            $query->where('name', 'like', '%'.$search.'%');
        }
        if ($muscleId = (int) $request->get('muscle_id')) {
            $query->whereJsonContains('bodypart_ids', $muscleId);
        }
        if ($toolId = (int) $request->get('tool_id')) {
            $query->whereJsonContains('equipment_ids', $toolId);
        }
        if ($typeId = (int) $request->get('type_id')) {
            $query->whereJsonContains('workout_type_ids', $typeId);
        }
        if ($injuryId = (int) $request->get('injury_id')) {
            $query->whereJsonContains('injury_ids', $injuryId);
        }
        if ($jointId = (int) $request->get('joint_id')) {
            $query->whereJsonContains('joint_ids', $jointId);
        }

        $injuries = Injure::all()->mapWithKeys(fn ($i) => [$i->id => $i->display_name]);
        $joints = ExerciseJoint::all()->mapWithKeys(fn ($j) => [$j->id => $j->display_name]);

        $items = $query->get()->map(function (VideoGallery $gallery) use ($bodyparts, $equipments, $types, $injuries, $joints) {
            $source = $gallery->sourceExercise;
            $muscleTags = collect($gallery->bodypart_ids ?: [])->map(fn ($id) => $bodyparts[$id] ?? null)->filter()->values()->all();
            $toolTags = collect($gallery->equipment_ids ?: [])->map(fn ($id) => $equipments[$id] ?? null)->filter()->values()->all();
            $typeTags = collect($gallery->workout_type_ids ?: [])->map(fn ($id) => $types[$id] ?? null)->filter()->values()->all();
            $injuryTags = collect($gallery->injury_ids ?: [])->map(fn ($id) => $injuries[$id] ?? null)->filter()->values()->all();
            $jointTags = collect($gallery->joint_ids ?: [])->map(fn ($id) => $joints[$id] ?? null)->filter()->values()->all();

            return [
                'id' => $gallery->id,
                'title' => $gallery->name ?: (__('message.exercise') . ' #' . $gallery->id),
                'type' => $source->type ?? 'sets',
                'based' => $source->based ?? 'reps',
                'sets' => ($source && $source->sets)
                    ? $source->sets
                    : [['reps' => null, 'time' => null, 'weight' => null, 'rest' => null]],
                'duration' => $source->duration ?? null,
                'image_url' => $gallery->thumbnail_url ?: asset('images/file.png'),
                'video_url' => $gallery->video_url,
                'source_exercise_id' => $gallery->source_exercise_id,
                'muscles' => $muscleTags,
                'tools' => $toolTags,
                'types' => $typeTags,
                'injuries' => $injuryTags,
                'joints' => $jointTags,
                'bodypart_ids' => $gallery->bodypart_ids ?: [],
                'equipment_ids' => $gallery->equipment_ids ?: [],
                'workout_type_ids' => $gallery->workout_type_ids ?: [],
                'injury_ids' => $gallery->injury_ids ?: [],
                'joint_ids' => $gallery->joint_ids ?: [],
            ];
        });

        return response()->json(['status' => true, 'data' => $items]);
    }

    public function workoutDaysExerciseDelete(Request $request)
    {
        $day = WorkoutDay::find($request->id);
        if (!$day) {
            return response()->json(['status' => false, 'message' => __('message.not_found_entry', ['name' => __('message.workout_days')])]);
        }
        $day->delete();

        return response()->json(['status' => true, 'message' => __('message.delete_form', ['form' => __('message.workout_days')])]);
    }

    protected function workoutAttributes(Request $request): array
    {
        $isGlobal = (string) $request->user_id === 'global';

        return [
            'title' => $request->title,
            'user_id' => $isGlobal ? null : ($request->user_id ?: null),
            'visibility' => $isGlobal ? 'public' : 'private',
            'price' => $isGlobal ? ($request->price ?? 0) : null,
            'level_id' => $request->level_id ?: null,
            'workout_type_id' => $request->workout_type_id ?: null,
            'status' => $request->status ?? 'active',
            'is_premium' => $request->boolean('is_premium') ? 1 : 0,
            'description' => $request->description,
            'plan_type' => in_array($request->plan_type, ['resistance', 'fitness', 'mobility'], true) ? $request->plan_type : 'resistance',
            'is_free' => $request->boolean('is_free'),
            'fitness_category_id' => $request->fitness_category_id ?: null,
            'mobility_category_id' => $request->mobility_category_id ?: null,
        ];
    }

    protected function decodeWeeks(WorkoutRequest $request): array
    {
        $decoded = json_decode((string) $request->input('weeks_json'), true);

        return is_array($decoded) ? $decoded : [];
    }

    protected function syncWeeks(Workout $workout, array $weeks): void
    {
        WorkoutDayExercise::where('workout_id', $workout->id)->delete();
        WorkoutDaySection::where('workout_id', $workout->id)->delete();
        $workout->workoutDay()->delete();

        $globalSequence = 0;
        foreach (array_values($weeks) as $weekIndex => $week) {
            $weekNumber = (int) ($week['week_number'] ?? ($weekIndex + 1));
            $weekName = trim((string) ($week['week_name'] ?? ''));
            foreach (array_values($week['days'] ?? []) as $dayData) {
                $nameEn = trim((string) ($dayData['name_en'] ?? $dayData['name'] ?? ''));
                $nameAr = trim((string) ($dayData['name_ar'] ?? ''));
                if ($nameEn === '' && $nameAr === '') {
                    continue;
                }

                $displayName = $nameEn !== '' ? $nameEn : $nameAr;
                $isRest = (int) ($dayData['is_rest'] ?? 0) === 1;
                $day = WorkoutDay::create([
                    'workout_id' => $workout->id,
                    'week_number' => max(1, $weekNumber),
                    'week_name' => $weekName !== '' ? $weekName : null,
                    'name' => $displayName,
                    'name_en' => $nameEn ?: $displayName,
                    'name_ar' => $nameAr ?: null,
                    'weekday' => $dayData['weekday'] ?? null,
                    'is_rest' => $isRest ? 1 : 0,
                    'sequence' => $globalSequence++,
                ]);

                if ($isRest) {
                    continue;
                }

                foreach (array_values($dayData['sections'] ?? []) as $sectionIndex => $sectionData) {
                    $techniqueId = (int) ($sectionData['resistance_technique_id'] ?? 0) ?: null;
                    $techniqueValue = trim((string) ($sectionData['technique'] ?? ''));
                    if ($techniqueId && $techniqueValue === '') {
                        $techniqueValue = (string) ResistanceTechnique::whereKey($techniqueId)->value('name');
                    }

                    $section = WorkoutDaySection::create([
                        'workout_id' => $workout->id,
                        'workout_day_id' => $day->id,
                        'title' => trim((string) ($sectionData['title'] ?? '')) ?: ('Section '.($sectionIndex + 1)),
                        'reps_type' => $sectionData['reps_type'] ?? 'reps_range',
                        'sets' => $sectionData['sets'] ?? null,
                        'reps_min' => $sectionData['reps_min'] ?? null,
                        'reps_max' => $sectionData['reps_max'] ?? null,
                        'time' => $sectionData['time'] ?? null,
                        'rest' => $sectionData['rest'] ?? null,
                        'rest_max' => !empty($sectionData['rest_max']) ? 1 : 0,
                        'technique' => $techniqueValue !== '' ? $techniqueValue : null,
                        'resistance_technique_id' => $techniqueId,
                        'notes' => $sectionData['notes'] ?? null,
                        'sequence' => $sectionIndex,
                    ]);

                    $setsPayload = null;
                    if (!empty($section->sets)) {
                        $setsPayload = [[
                            'reps' => $section->reps_min,
                            'time' => null,
                            'weight' => null,
                            'rest' => $section->rest,
                        ]];
                    }

                    foreach (array_values($sectionData['exercises'] ?? []) as $exIndex => $exRow) {
                        $galleryId = (int) ($exRow['video_gallery_id'] ?? 0);
                        if ($galleryId <= 0) {
                            continue;
                        }
                        $gallery = VideoGallery::find($galleryId);
                        if (!$gallery) {
                            continue;
                        }

                        WorkoutDayExercise::create([
                            'workout_id' => $workout->id,
                            'workout_day_id' => $day->id,
                            'workout_day_section_id' => $section->id,
                            'video_gallery_id' => $gallery->id,
                            'exercise_id' => $gallery->source_exercise_id,
                            'sets' => $setsPayload,
                            'duration' => $exRow['duration'] ?? null,
                            'sequence' => $exIndex,
                        ]);
                    }
                }
            }
        }
    }

    protected function syncAssignWorkout(Workout $workout): void
    {
        AssignWorkout::where('workout_id', $workout->id)->delete();
        if ($workout->user_id) {
            AssignWorkout::create([
                'user_id' => $workout->user_id,
                'workout_id' => $workout->id,
            ]);
        }
    }

    protected function exerciseFilterOptions(): array
    {
        return [
            'muscles' => BodyPart::orderBy('name_en')->get()->map(fn ($b) => (object) [
                'id' => $b->id,
                'title' => $b->display_name,
            ]),
            'tools' => Equipment::orderBy('name_en')->get()->map(fn ($e) => (object) [
                'id' => $e->id,
                'title' => $e->display_name,
            ]),
            'types' => WorkoutType::orderBy('name_en')->get()->map(fn ($t) => (object) [
                'id' => $t->id,
                'title' => $t->display_name,
            ]),
            'injuries' => Injure::active()->orderBy('name_en')->get()->map(fn ($i) => (object) [
                'id' => $i->id,
                'title' => $i->display_name,
            ]),
            'joints' => ExerciseJoint::active()->orderBy('name_en')->get()->map(fn ($j) => (object) [
                'id' => $j->id,
                'title' => $j->display_name,
            ]),
        ];
    }

    protected function techniqueOptions()
    {
        return ResistanceTechnique::active()->orderBy('name')->get(['id', 'name', 'has_value']);
    }

    protected function defaultSection(string $planType = 'resistance'): array
    {
        $settings = WorkoutSettingsController::defaults();
        $repsType = $planType === 'fitness'
            ? ($settings['default_fitness_reps_type'] ?? 'all')
            : ($settings['default_reps_type'] ?? 'reps_range');

        return [
            'title' => 'Section 1',
            'reps_type' => $repsType,
            'sets' => 4,
            'reps_min' => 12,
            'reps_max' => 12,
            'time' => '00:00:00',
            'rest' => '00:01:00',
            'rest_max' => 0,
            'technique' => '',
            'resistance_technique_id' => null,
            'notes' => '',
            'exercises' => [],
        ];
    }

    protected function defaultDay(int $index = 0, string $weekday = 'saturday', string $planType = 'resistance'): array
    {
        return [
            'name_ar' => __('message.day').' '.($index + 1),
            'name_en' => 'Day '.($index + 1),
            'weekday' => $weekday,
            'is_rest' => 0,
            'bulk' => [
                'sets' => 4,
                'reps' => 12,
                'max_reps' => 12,
                'rpe' => 9,
                'rest' => '00:01:00',
            ],
            'sections' => [$this->defaultSection($planType)],
        ];
    }

    protected function defaultWeeks(string $planType = 'resistance'): array
    {
        return [[
            'week_number' => 1,
            'week_name' => '',
            'days' => [$this->defaultDay(0, 'saturday', $planType)],
        ]];
    }

    protected function mapExerciseRow(WorkoutDayExercise $item): array
    {
        $gallery = $item->videoGallery;
        if (!$gallery && $item->exercise_id) {
            $gallery = VideoGallery::where('source_exercise_id', $item->exercise_id)->first();
        }
        $exercise = $item->exercise;

        return [
            'video_gallery_id' => $gallery?->id ?? $item->video_gallery_id,
            'exercise_id' => $item->exercise_id ?: ($gallery?->source_exercise_id ?? null),
            'title' => $gallery?->name ?: ($exercise?->title ?? ''),
            'image_url' => $gallery
                ? ($gallery->thumbnail_url ?: asset('images/file.png'))
                : ($exercise ? getSingleMedia($exercise, 'exercise_image', null) : asset('images/file.png')),
            'duration' => $item->duration,
        ];
    }

    protected function weeksPayload(Workout $workout): array
    {
        if ($workout->workoutDay->isEmpty()) {
            return $this->defaultWeeks();
        }

        $grouped = $workout->workoutDay->sortBy('sequence')->groupBy(function (WorkoutDay $day) {
            return max(1, (int) ($day->week_number ?: 1));
        });

        return $grouped->sortKeys()->values()->map(function ($days, $idx) {
            $weekNumber = (int) ($days->first()->week_number ?: ($idx + 1));

            return [
                'week_number' => $weekNumber,
                'week_name' => $days->first()->week_name ?: '',
                'days' => $days->values()->map(function (WorkoutDay $day) {
                    $sections = $day->sections;
                    if ($sections->isEmpty() && !$day->is_rest) {
                        $fallbackExercises = $day->workoutDayExercise->sortBy('sequence')->values()->map(fn ($item) => $this->mapExerciseRow($item))->all();
                        $sectionList = [array_merge($this->defaultSection(), ['exercises' => $fallbackExercises])];
                    } else {
                        $sectionList = $sections->values()->map(function (WorkoutDaySection $section) {
                            return [
                                'title' => $section->title ?: 'Section',
                                'reps_type' => $section->reps_type ?: 'reps_range',
                                'sets' => $section->sets,
                                'reps_min' => $section->reps_min,
                                'reps_max' => $section->reps_max,
                                'time' => $section->time,
                                'rest' => $section->rest,
                                'rest_max' => (int) $section->rest_max,
                                'technique' => $section->technique,
                                'resistance_technique_id' => $section->resistance_technique_id,
                                'notes' => $section->notes,
                                'exercises' => $section->exercises->map(fn ($item) => $this->mapExerciseRow($item))->values()->all(),
                            ];
                        })->all();
                    }

                    return [
                        'name_ar' => $day->name_ar ?: $day->name,
                        'name_en' => $day->name_en ?: $day->name,
                        'weekday' => $day->weekday,
                        'is_rest' => (int) $day->is_rest,
                        'bulk' => [
                            'sets' => $sectionList[0]['sets'] ?? 4,
                            'reps' => $sectionList[0]['reps_min'] ?? 12,
                            'max_reps' => $sectionList[0]['reps_max'] ?? 12,
                            'rpe' => 9,
                            'rest' => $sectionList[0]['rest'] ?? '00:01:00',
                        ],
                        'sections' => $day->is_rest ? [] : $sectionList,
                    ];
                })->all(),
            ];
        })->all();
    }
}
