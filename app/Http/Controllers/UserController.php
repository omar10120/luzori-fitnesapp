<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\UsersDataTable;
use App\Models\User;
use App\Models\AssignDiet;
use App\Models\AssignWorkout;
use App\Models\Diet;
use App\Models\Workout;
use App\Models\FoodAnalysisRequest;
use App\Helpers\AuthHelper;
use App\Models\Role;
use App\Http\Requests\UserRequest;
use App\DataTables\SubscriptionDataTable;
use App\Exports\UserReportExport;
use App\Models\UserGraph;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(UsersDataTable $dataTable)
    {
        $pageTitle = __('message.all_clients');
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            $message = __('message.permission_denied_for_account');
            return redirect()->back()->withErrors($message);
        }

        $assets = ['data-table'];

        $headerAction = $auth_user->can('user-add') ? '<a href="' . route('users.create') . '" class="btn btn-sm btn-dark text-warning" role="button">+ ' . __('message.add_new') . '</a>' : '';

        return $dataTable->render('global.user-datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!auth()->user()->can('user-add')) {
            $message = __('message.permission_denied_for_account');
            return redirect()->back()->withErrors($message);
        }
        $assets = ['phone'];
        $pageTitle = __('message.add_form_title', ['form' => __('message.user')]);
        $roles = Role::where('status', 1)->where('name', 'user')->get()->pluck('title', 'name');
        return view('users.form', compact('pageTitle', 'roles', 'assets'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserRequest $request)
    {
        if (!auth()->user()->can('user-add')) {
            $message = __('message.permission_denied_for_account');
            return redirect()->back()->withErrors($message);
        }

        $request['password'] = bcrypt($request->password);
        $request['username'] = $request->username ?? stristr($request->email, "@", true) . rand(100, 1000);
        $request['display_name'] = $request['first_name'] . " " . $request['last_name'];
        $request['created_by'] = auth()->id();
        $user = User::create($request->all());

        storeMediaFile($user, $request->profile_image, 'profile_image');

        $user->assignRole($request->user_type);

        // Save user Profile data...
        // $user->userProfile()->create($request->userProfile);

        return redirect()->route('users.index')->withSuccess(__('message.save_form', ['form' => __('message.user')]));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function searchClient(Request $request)
    {
        $authUser = auth()->user();

        if (!$authUser || !$authUser->can('user-show')) {
            return response()->json(['status' => false, 'results' => []], 403);
        }

        $query = trim((string) $request->get('q', ''));

        if ($query === '') {
            return response()->json(['status' => true, 'results' => []]);
        }

        $users = User::where('user_type', 'user')
            ->where(function ($q) use ($query) {
                $search = strtolower($query);

                $q->where('id', $query)
                    ->orWhere('email', 'like', "%{$query}%")
                    ->orWhere('username', 'like', "%{$query}%")
                    ->orWhere('display_name', 'like', "%{$query}%")
                    ->orWhere('first_name', 'like', "%{$query}%")
                    ->orWhere('last_name', 'like', "%{$query}%")
                    ->orWhereRaw('LOWER(CONCAT(first_name, " ", last_name)) LIKE ?', ["%{$search}%"]);
            })
            ->orderBy('id', 'desc')
            ->limit(8)
            ->get(['id', 'first_name', 'last_name', 'display_name', 'email', 'username']);

        $results = $users->map(function ($user) {
            $name = trim($user->display_name ?: ($user->first_name . ' ' . $user->last_name) ?: $user->username);

            return [
                'id' => $user->id,
                'name' => $name,
                'email' => $user->email ?: '—',
                'profile_url' => route('users.show', ['id' => $user->id]),
            ];
        })->values();

        return response()->json([
            'status' => true,
            'results' => $results,
        ]);
    }

    public function show(SubscriptionDataTable $dataTable, $id, $tab = 'detail')
    {
        $user = auth()->user();
        if (!$user->can('user-show')) {
            $message = __('message.permission_denied_for_account');
            return redirect()->back()->withErrors($message);
        }

        $data = User::with(['userProfile', 'roles', 'clientGroup', 'clientType'])->findOrFail($id);
        $profileImage = getSingleMedia($data, 'profile_image');
        $activeSubscription = \App\Models\Subscription::with('package')
            ->where('user_id', $id)
            ->where('status', config('constant.SUBSCRIPTION_STATUS.ACTIVE'))
            ->latest('id')
            ->first();
        $activePackage = $activeSubscription?->package;

        $type = $tab ?? 'detail';
        $tabTitles = [
            'detail' => __('message.profile_overview'),
            'observations' => __('message.observations'),
            'challenges' => __('message.challenges'),
            'check-ins' => __('message.check_ins'),
            'habits' => __('message.habits'),
            'medical' => __('message.medical'),
            'medical-case' => __('message.medical_case'),
            'injuries' => __('message.injuries'),
            'health-tracking' => __('message.health_tracking'),
            'inbody' => __('message.inbody'),
            'measurements' => __('message.measurements'),
            'health-metrics' => __('message.health_metrics'),
            'nutrition' => __('message.nutrition'),
            'diets' => __('message.diets'),
            'diet-builder' => __('message.diet_builder'),
            'meal-gallery' => __('message.meal_gallery'),
            'files' => __('message.files'),
            'gallery' => __('message.gallery'),
            'workout' => __('message.workout'),
            'resistance' => __('message.resistance'),
            'fitness' => __('message.fitness'),
            'mobility' => __('message.mobility'),
            'weight-log' => __('message.weight_log'),
            'subscription' => __('message.finance'),
            'workout-history' => __('message.workout_history'),
            'diet-history' => __('message.diet_history'),
            'matrix' => __('message.matrix'),
            'daily-step-water-tracking' => __('message.daily_step_water_tracking'),
        ];
        $pageTitle = $tabTitles[$type] ?? __('message.profile_overview');

        $profileTabs = [
            'detail', 'files', 'gallery', 'observations', 'challenges', 'check-ins', 'habits',
            'medical', 'medical-case', 'injuries',
            'health-tracking', 'inbody', 'measurements', 'health-metrics',
            'nutrition', 'diets', 'diet-builder', 'meal-gallery',
            'workout', 'resistance', 'fitness', 'mobility', 'weight-log', 'subscription',
        ];

        if (in_array($type, $profileTabs, true)) {
            $observations = collect();
            $pendingCheckIns = collect();
            $injuries = collect();
            $inbodyRecords = collect();
            $workoutPlans = collect();
            $clientInjuries = collect();
            $weightLogs = collect();
            $assignedDiets = collect();
            $mealGallery = collect();
            $clientNotes = \App\Models\ClientNote::with('agent')
                ->where('user_id', $id)
                ->latest('contact_date')
                ->latest('id')
                ->take(5)
                ->get();
            $data->loadMissing('followUp');
            $assets = [];

            if ($type === 'observations') {
                $observations = \App\Models\ClientObservation::with('creator')
                    ->where('user_id', $id)
                    ->latest()
                    ->get();
            }
            if ($type === 'check-ins') {
                $pendingCheckIns = \App\Models\ClientCheckInSchedule::with('checkIn')
                    ->where('user_id', $id)
                    ->whereIn('status', ['upcoming', 'unsubmitted'])
                    ->orderBy('due_at')
                    ->get();
            }
            if ($type === 'injuries') {
                $injuries = \App\Models\ClientInjury::with('injure')
                    ->where('user_id', $id)
                    ->latest()
                    ->get();
            }
            $medicalCases = collect();
            if ($type === 'medical-case') {
                $medicalCases = \App\Models\ClientMedicalCase::where('user_id', $id)->latest()->get();
            }
            if ($type === 'inbody' || $type === 'health-tracking') {
                if ($type === 'health-tracking') {
                    return redirect()->route('users.show', [$id, 'inbody']);
                }
                $inbodyRecords = \App\Models\ClientInbodyRecord::where('user_id', $id)
                    ->latest('recorded_at')
                    ->latest('id')
                    ->get();
            }
            if (in_array($type, ['resistance', 'fitness', 'mobility'], true)) {
                $workoutPlans = \App\Models\Workout::with(['fitnessCategory', 'mobilityCategory'])
                    ->where('user_id', $id)
                    ->where('plan_type', $type)
                    ->latest('id')
                    ->get();
                $clientInjuries = \App\Models\ClientInjury::with('injure')
                    ->where('user_id', $id)
                    ->latest()
                    ->get();
            }
            if ($type === 'weight-log') {
                $weightLogs = \App\Models\UserGraph::where('user_id', $id)
                    ->where('type', 'weight')
                    ->orderByDesc('date')
                    ->orderByDesc('id')
                    ->get();
            }
            if (in_array($type, ['diets', 'diet-builder'], true)) {
                $assignedDiets = Diet::where('user_id', $id)->latest('id')->get();
            }
            if ($type === 'medical') {
                return redirect()->route('users.show', [$id, 'medical-case']);
            }
            if ($type === 'nutrition') {
                return redirect()->route('users.show', [$id, 'diets']);
            }
            if ($type === 'workout') {
                return redirect()->route('users.show', [$id, 'resistance']);
            }
            if ($type === 'subscription') {
                return $dataTable->with('user_id', $id)->render('users.client_profile', compact(
                    'pageTitle', 'data', 'type', 'profileImage', 'activeSubscription', 'activePackage',
                    'observations', 'pendingCheckIns', 'injuries', 'inbodyRecords', 'workoutPlans',
                    'clientInjuries', 'weightLogs', 'assignedDiets', 'mealGallery', 'clientNotes', 'medicalCases', 'assets'
                ));
            }

            return view('users.client_profile', compact(
                'pageTitle', 'data', 'type', 'profileImage', 'activeSubscription', 'activePackage',
                'observations', 'pendingCheckIns', 'injuries', 'inbodyRecords', 'workoutPlans',
                'clientInjuries', 'weightLogs', 'assignedDiets', 'mealGallery', 'clientNotes', 'medicalCases', 'assets'
            ));
        }

        switch ($type) {
            case 'workout-history':
            case 'diet-history':
                return view('users.profile', compact('pageTitle', 'data', 'profileImage', 'type', 'activeSubscription', 'activePackage'));

            case 'matrix':
                return view('users.profile', compact('pageTitle', 'data', 'type', 'activeSubscription', 'activePackage'));

            case 'daily-step-water-tracking':
                $goals = $data->userGraph()->latestPerType()->pluck('value','type');
                $filter = request('type', 'week');

                $stepGraph = $data->userProfile ? $data->userProfile->dailyStepsGoals()->latestData($data->id)->filter($filter)->orderBy('date', 'asc')->get(['date', 'value', 'goal_value']) : collect();
                $waterGraph = $data->userProfile ? $data->userProfile->dailyWaterGoals()->latestData($data->id)->filter($filter)->orderBy('date', 'asc')->get(['date', 'value', 'goal_value']) : collect();

                if (request()->ajax()) {
                    $graph = request('step_value') ? $stepGraph : $waterGraph;
                    $dates = $graph->pluck('date')->unique()->values();
                    $values = [];
                    $goals  = [];
                    foreach ($dates as $date) {
                        $row = $graph->firstWhere('date', $date);
                        $values[] = $row->value ?? 0;
                        $goals[]  = $row->goal_value ?? 0;
                    }
                    return response()->json([
                        'dates'       => $dates,
                        'values'      => $values,
                        'goal_value'  => $goals,
                    ]);
                }
                $tracking = [
                    'step_goal'   => data_get($goals, 'step_track', 0),
                    'water_goal'  => data_get($goals, 'water_track', 0),
                    'today_steps' => $data->userProfile->today_daily_steps_value ?? 0,
                    'today_water' => $data->userProfile->today_daily_water_value ?? 0,
                    'step_graph'  => $stepGraph,
                    'water_graph' => $waterGraph,
                    'step_circle' => $data->userProfile?->step_circle ?? [],
                    'water_circle' => $data->userProfile?->water_circle ?? [],
                ];
                return view('users.profile', compact('pageTitle', 'data', 'type', 'tracking'));

            default:
                return view('users.client_profile', compact('pageTitle', 'data', 'type', 'profileImage', 'activeSubscription', 'activePackage'));
        }
    }

    public function toggleBlacklist($id)
    {
        $auth = auth()->user();
        if (!$auth->can('user-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }
        $client = User::where('user_type', 'user')->findOrFail($id);
        $client->is_blacklisted = !$client->is_blacklisted;
        $client->save();

        return redirect()->route('users.show', $client->id)
            ->withSuccess($client->is_blacklisted
                ? __('message.added_to_blacklist')
                : __('message.removed_from_blacklist'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!auth()->user()->can('user-edit')) {
            $message = __('message.permission_denied_for_account');
            return redirect()->back()->withErrors($message);
        }

        $data = User::with('userProfile')->findOrFail($id);
        $assets = ['phone'];

        $pageTitle = __('message.update_form_title', ['form' => __('message.user')]);

        $profileImage = getSingleMedia($data, 'profile_image');
        $roles = Role::where('status', 1)->where('name', 'user')->get()->pluck('title', 'name');

        return view('users.form', compact('data', 'id', 'profileImage', 'pageTitle', 'roles', 'assets'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UserRequest $request, $id)
    {
        if (!auth()->user()->can('user-edit')) {
            $message = __('message.permission_denied_for_account');
            return redirect()->back()->withErrors($message);
        }

        $user = User::with('userProfile')->findOrFail($id);
        $request['display_name'] = $request['first_name'] . " " . $request['last_name'];
        $user->removeRole($user->user_type);

        // User user data..
        $user->fill($request->all())->update();

        $user->assignRole($request['user_type']);
        // Save user image...
        if (isset($request->profile_image) && $request->profile_image != null) {
            $user->clearMediaCollection('profile_image');
            $user->addMediaFromRequest('profile_image')->toMediaCollection('profile_image');
        }

        // user profile data....
        // $user->userProfile->fill($request->userProfile)->update();

        if (auth()->check()) {
            return redirect()->route('users.index')->withSuccess(__('message.update_form', ['form' => __('message.user')]));
        }
        return redirect()->back()->withSuccess(__('message.update_form', ['form' => __('message.user')]));
    }

    public function deactivate($id)
    {
        if (!auth()->user()->can('user-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $user = User::where('user_type', 'user')->findOrFail($id);
        $user->status = 'inactive';
        $user->save();

        return redirect()->back()->withSuccess(__('message.user_deactivated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('user-delete')) {
            $message = __('message.permission_denied_for_account');
            return redirect()->back()->withErrors($message);
        }

        $user = User::findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.user')]);

        if ($user != '') {
            $user->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.user')]);
        }

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message, 'datatable_reload' => 'dataTable_wrapper']);
        }

        return redirect()->back()->with($status, $message);
    }

    public function assignDietForm(Request $request)
    {
        $user_id = request('user_id');
        $view = view('users.assign_diet', compact('user_id'))->render();
        return response()->json(['data' =>  $view, 'status' => true]);
    }

    public function getAssignDietList(Request $request)
    {
        $user_id = request('user_id');
        $data = Diet::where('user_id', $user_id)->orderBy('id', 'desc')->get();
        $view = view('users.assign-diet-list', compact('user_id', 'data'))->render();
        return response()->json(['data' => $view, 'status' => true]);
    }

    public function assignDietSave(Request $request)
    {
        if (packageProgramLimitReached('diet', request('user_id'))) {
            return response()->json([
                'status' => false,
                'event' => 'validation',
                'message' => __('message.package_limit_reached', ['form' => __('message.diet')]),
            ], 422);
        }

        $data = $request->all();
        unset($data['_token']);
        AssignDiet::updateOrCreate(['user_id' => request('user_id'), 'diet_id' => request('diet_id')]);

        $message = __('message.assigndiet');

        return response()->json(['status' => true, 'type' => 'diet', 'event' => 'norefresh', 'message' => $message]);
    }

    public function getAssignWorkoutList(Request $request)
    {
        $user_id = request('user_id');
        $data = Workout::with('workoutDay')->where('user_id', $user_id)->orderBy('id', 'desc')->get();
        $view = view('users.assign-workout-list', compact('user_id', 'data'))->render();
        return response()->json(['data' => $view, 'status' => true]);
    }

    public function getFoodRecognitionList(Request $request)
    {
        $user_id = request('user_id');
        $data = FoodAnalysisRequest::where('user_id', $user_id)->latest()->get();
        $view = view('users.subscription-list', compact('user_id', 'data'))->render();
        return response()->json(['data' => $view, 'status' => true]);
    }

    public function foodRecognitionIndex(Request $request)
    {
        if (!auth()->user()->can('subscription-list')) {
            $message = __('message.permission_denied_for_account');
            return redirect()->back()->withErrors($message);
        }

        $pageTitle = 'Food Recognition';
        $data = FoodAnalysisRequest::with('user')->latest()->paginate(20);

        return view('users.food-recognition-index', compact('pageTitle', 'data'));
    }

    public function assignDietDestroy(Request $request)
    {
        $assigndiet = AssignDiet::where('user_id', $request->user_id)->where('diet_id', $request->diet_id)->first();

        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.assigndiet')]);
        if ($assigndiet != '') {
            $assigndiet->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.assigndiet')]);
        }

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message, 'type' => 'diet', 'event' => 'norefresh']);
        }

        return redirect()->back()->with($status, $message);
    }

    public function assignWorkoutForm(Request $request)
    {
        $user_id = request('user_id');
        $view = view('users.assign_workout', compact('user_id'))->render();
        return response()->json(['data' =>  $view, 'status' => true]);
    }
    public function assignWorkoutSave(Request $request)
    {
        if (packageProgramLimitReached('workout', request('user_id'))) {
            return response()->json([
                'status' => false,
                'event' => 'validation',
                'message' => __('message.package_limit_reached', ['form' => __('message.workout')]),
            ], 422);
        }

        $data = $request->all();
        unset($data['_token']);
        AssignWorkout::updateOrCreate(['user_id' => request('user_id'), 'workout_id' => request('workout_id')]);

        $message = __('message.assignworkout');

        return response()->json(['status' => true,  'type' => 'workout', 'event' => 'norefresh', 'message' => $message]);
    }

    public function assignWorkoutDestroy(Request $request)
    {
        $assignworkout = AssignWorkout::where('user_id', $request->user_id)->where('workout_id', $request->workout_id)->first();

        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.assignworkout')]);
        if ($assignworkout != '') {
            $assignworkout->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.assignworkout')]);
        }

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message, 'type' => 'workout', 'event' => 'norefresh']);
        }

        return redirect()->back()->with($status, $message);
    }

    public function fetchUserGraphData($type, $unit, $dateValue, $user_id)
    {

        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        $dataArray = [];
        $dateArray = [];

        switch ($dateValue) {
            case 'month':
                $data = UserGraph::whereYear('date', $currentYear)->whereMonth('date', $currentMonth);
                break;
            case 'week':
                $data = UserGraph::whereBetween('date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
            case 'year':
                $data = UserGraph::whereYear('date', $currentYear);
                break;
            default:
                $data = UserGraph::query();
                break;
        }

        $userWeightValues = $data->where('user_id', $user_id)->where('type', $type)->where('unit', $unit)->orderBy('date', 'asc')->get(['value', 'date']);
        foreach ($userWeightValues as $record) {
            $dataArray[] = $record->value;
            $dateArray[] = $record->date;
        }

        return [
            'data' => $dataArray,
            'category' => $dateArray
        ];
    }

    public function fetchUserGraph(Request $request)
    {
        if (!$request->ajax()) {
            abort(403, __('message.action_is_unauthorized'));
        }

        $unit = $request->unit;
        $type = $request->type;
        $dateValue = $request->dateValue;
        $user_id = $request->id;

        $graphData = $this->fetchUserGraphData($type, $unit, $dateValue, $user_id);
        $data = $graphData['data'];
        $category = $graphData['category'];

        return response()->json([
            'data' => $data,
            'category' => $category
        ]);
    }

    public function downloadUserReport(Request $request, $fileType = 'xlsx')
    {
        $startDate = $request->input('from_date');
        $endDate   = $request->input('to_date');

        $user_data = User::userReport()->get();
        $export = new UserReportExport($user_data, $request);
        $filenameDatePart = '';
        if ($startDate && $endDate) {
            $filenameDatePart = "_{$startDate}_to_{$endDate}";
        } elseif ($startDate) {
            $filenameDatePart = "_from_{$startDate}";
        } elseif ($endDate) {
            $filenameDatePart = "_to_{$endDate}";
        } else {
            $filenameDatePart = "_" . now()->format('Y-m-d');
        }

        $filename = "user-report{$filenameDatePart}.{$fileType}";
        $format = match (strtolower($fileType)) {
            'csv'  => \Maatwebsite\Excel\Excel::CSV,
            'xls'  => \Maatwebsite\Excel\Excel::XLS,
            'ods'  => \Maatwebsite\Excel\Excel::ODS,
            'html' => \Maatwebsite\Excel\Excel::HTML,
            default => \Maatwebsite\Excel\Excel::XLSX,
        };

        return Excel::download($export, $filename, $format);
    }

    public function downloadUserReportPdf(Request $request)
    {

        $user_data = User::userReport()->get();

        $export     = new UserReportExport($user_data, $request);
        $collection = $export->collection();
        $mappedData = $collection->map([$export, 'map']);
        $headings   = $export->headings();

        $pdf = Pdf::loadView('users.user-report', [
            'headings'   => $headings,
            'mappedData' => $mappedData,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('user-report.pdf');
    }
}
