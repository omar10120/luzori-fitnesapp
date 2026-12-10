<?php

namespace App\Http\Controllers;

use App\DataTables\WorkoutDataTable;
use App\Helpers\AuthHelper;
use App\Http\Requests\WorkoutRequest;
use App\Models\AssignWorkout;
use App\Models\Exercise;
use App\Models\VideoGallery;
use App\Models\Workout;
use App\Models\WorkoutDay;
use App\Models\WorkoutDayExercise;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WorkoutController extends Controller
{
    public function index(WorkoutDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title', ['form' => __('message.workout')]);
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('workout-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }
        $assets = ['data-table'];
        $headerAction = $auth_user->can('workout-add')
            ? '<a href="'.route('workout.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', ['form' => __('message.workout')]).'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create(Request $request)
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.add_form_title', ['form' => __('message.workout')]);
        $prefillUserId = $request->get('user_id');
        $daysData = $this->defaultDays();

        return view('workout.form', compact('pageTitle', 'prefillUserId', 'daysData'));
    }

    public function store(WorkoutRequest $request)
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        DB::transaction(function () use ($request) {
            $workout = Workout::create($this->workoutAttributes($request));
            if ($request->hasFile('workout_image')) {
                storeMediaFile($workout, $request->file('workout_image'), 'workout_image');
            }
            $this->syncDays($workout, $request->input('days', []));
            $this->syncAssignWorkout($workout);
        });

        return redirect()->route('workout.index')->withSuccess(__('message.save_form', ['form' => __('message.workout')]));
    }

    public function edit($id)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $data = Workout::with(['workoutDay.workoutDayExercise.exercise', 'workoutDay.workoutDayExercise.videoGallery', 'customer', 'level', 'workouttype'])->findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.workout')]);
        $daysData = $this->daysPayload($data);
        $prefillUserId = null;

        return view('workout.form', compact('data', 'id', 'pageTitle', 'daysData', 'prefillUserId'));
    }

    public function update(WorkoutRequest $request, $id)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $workout = Workout::findOrFail($id);

        DB::transaction(function () use ($request, $workout) {
            $workout->fill($this->workoutAttributes($request))->save();
            if ($request->hasFile('workout_image')) {
                $workout->clearMediaCollection('workout_image');
                $workout->addMediaFromRequest('workout_image')->toMediaCollection('workout_image');
            }
            $this->syncDays($workout, $request->input('days', []));
            $this->syncAssignWorkout($workout);
        });

        return redirect()->route('workout.index')->withSuccess(__('message.update_form', ['form' => __('message.workout')]));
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

        $source = Workout::with(['workoutDay.workoutDayExercise.exercise', 'workoutDay.workoutDayExercise.videoGallery', 'level', 'workouttype'])->findOrFail($id);
        $pageTitle = __('message.duplicate').' — '.$source->title;
        $data = $source->replicate(['slug', 'user_id']);
        $data->user_id = null;
        $data->visibility = 'public';
        $data->title = $source->title.' ('.__('message.duplicate').')';
        $daysData = $this->daysPayload($source);
        $prefillUserId = null;
        $id = null;

        return view('workout.form', compact('data', 'id', 'pageTitle', 'daysData', 'prefillUserId'));
    }

    public function pdf($id)
    {
        if (!auth()->user()->can('workout-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $workout = Workout::with(['workoutDay.workoutDayExercise.exercise', 'workoutDay.workoutDayExercise.videoGallery', 'customer', 'level', 'workouttype'])->findOrFail($id);
        $pdf = Pdf::loadView('workout.pdf', compact('workout'))->setPaper('a4', 'portrait');
        $filename = 'workout-'.$workout->id.'-'.str_replace(' ', '-', $workout->title).'.pdf';

        return $pdf->download($filename);
    }

    public function exerciseGalleryJson(Request $request)
    {
        $items = VideoGallery::with('sourceExercise')->latest()->get()->map(function (VideoGallery $gallery) {
            $source = $gallery->sourceExercise;

            return [
                'id' => $gallery->id,
                'title' => $gallery->name ?: (__('message.exercise') . ' #' . $gallery->id),
                'type' => $source->type ?? 'sets',
                'based' => $source->based ?? 'reps',
                'sets' => ($source && $source->sets)
                    ? $source->sets
                    : [['reps' => null, 'time' => null, 'weight' => null, 'rest' => null]],
                'duration' => $source->duration ?? null,
                'seconds_per_rep' => $source->seconds_per_rep ?? null,
                'image_url' => $gallery->thumbnail_url ?: asset('images/file.png'),
                'video_url' => $gallery->video_url,
                'source_exercise_id' => $gallery->source_exercise_id,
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
        ];
    }

    protected function syncDays(Workout $workout, array $days): void
    {
        WorkoutDayExercise::where('workout_id', $workout->id)->delete();
        $workout->workoutDay()->delete();

        foreach (array_values($days) as $index => $dayData) {
            $name = trim($dayData['name'] ?? '');
            if ($name === '') {
                continue;
            }

            $isRest = (int) ($dayData['is_rest'] ?? 0) === 1;
            $day = WorkoutDay::create([
                'workout_id' => $workout->id,
                'name' => $name,
                'weekday' => $dayData['weekday'] ?? null,
                'is_rest' => $isRest ? 1 : 0,
                'sequence' => $index,
            ]);

            if ($isRest) {
                continue;
            }

            foreach (array_values($dayData['exercises'] ?? []) as $exIndex => $exRow) {
                $galleryId = (int) ($exRow['video_gallery_id'] ?? $exRow['exercise_id'] ?? 0);
                if ($galleryId <= 0) {
                    continue;
                }

                $gallery = VideoGallery::find($galleryId);
                if (!$gallery) {
                    continue;
                }

                $sets = $exRow['sets'] ?? null;
                if (is_string($sets)) {
                    $decoded = json_decode($sets, true);
                    $sets = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
                }

                WorkoutDayExercise::create([
                    'workout_id' => $workout->id,
                    'workout_day_id' => $day->id,
                    'video_gallery_id' => $gallery->id,
                    'exercise_id' => $gallery->source_exercise_id,
                    'sets' => $sets,
                    'duration' => $exRow['duration'] ?? null,
                    'sequence' => $exIndex,
                ]);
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

    protected function defaultDays(): array
    {
        return [[
            'name' => __('message.day').' 1',
            'weekday' => '',
            'is_rest' => 0,
            'exercises' => [],
        ]];
    }

    protected function daysPayload(Workout $workout): array
    {
        if ($workout->workoutDay->isEmpty()) {
            return $this->defaultDays();
        }

        return $workout->workoutDay->sortBy('sequence')->values()->map(function (WorkoutDay $day) {
            return [
                'name' => $day->name ?: (__('message.day').' '.($day->sequence + 1)),
                'weekday' => $day->weekday,
                'is_rest' => (int) $day->is_rest,
                'exercises' => $day->is_rest ? [] : $day->workoutDayExercise->sortBy('sequence')->values()->map(function (WorkoutDayExercise $item) {
                    $gallery = $item->videoGallery;
                    if (!$gallery && $item->exercise_id) {
                        $gallery = VideoGallery::where('source_exercise_id', $item->exercise_id)->first();
                    }
                    $exercise = $item->exercise;
                    $sets = $item->sets;
                    if (!$sets && $exercise) {
                        $sets = $exercise->sets;
                    }

                    $title = $gallery?->name
                        ?: ($exercise?->title ?? '')
                        ?: '';
                    $image = $gallery
                        ? ($gallery->thumbnail_url ?: asset('images/file.png'))
                        : ($exercise ? getSingleMedia($exercise, 'exercise_image', null) : asset('images/file.png'));

                    return [
                        'video_gallery_id' => $gallery?->id ?? $item->video_gallery_id,
                        'exercise_id' => $item->exercise_id ?: ($gallery?->source_exercise_id ?? null),
                        'title' => $title,
                        'type' => $exercise?->type ?? 'sets',
                        'based' => $exercise?->based ?? 'reps',
                        'image_url' => $image,
                        'sets' => $sets ?: [['reps' => null, 'time' => null, 'weight' => null, 'rest' => null]],
                        'duration' => $item->duration ?: ($exercise?->duration ?? null),
                    ];
                })->all(),
            ];
        })->all();
    }
}
