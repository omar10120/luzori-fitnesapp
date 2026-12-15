<?php

namespace App\Http\Controllers;

use App\DataTables\DietDataTable;
use App\Helpers\AuthHelper;
use App\Http\Requests\DietRequest;
use App\Models\AssignDiet;
use App\Models\Diet;
use App\Models\DietMeal;
use App\Models\DietMealFood;
use App\Models\Food;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DietController extends Controller
{
    public function index(DietDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title', ['form' => __('message.diet')]);
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('diet-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }
        $assets = ['data-table'];

        $headerAction = $auth_user->can('diet-add')
            ? '<a href="'.route('diet.create').'" class="btn btn-sm btn-primary" role="button">'.__('message.add_form_title', ['form' => __('message.diet')]).'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create(Request $request)
    {
        if (!auth()->user()->can('diet-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.add_form_title', ['form' => __('message.diet')]);
        $prefillUserId = $request->get('user_id');
        $duplicateFrom = null;
        $mealsData = $this->defaultMeals();

        return view('diet.form', compact('pageTitle', 'prefillUserId', 'duplicateFrom', 'mealsData'));
    }

    public function store(DietRequest $request)
    {
        if (!auth()->user()->can('diet-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $userId = $request->user_id ?: null;
        if ($userId && packageProgramLimitReached('diet', $userId)) {
            return redirect()->back()->withInput()->withErrors(__('message.package_limit_reached', ['form' => __('message.diet')]));
        }

        $diet = DB::transaction(function () use ($request) {
            $diet = Diet::create($this->dietAttributes($request));
            $this->syncMeals($diet, $request->input('meals', []));
            $diet->recalculateTotalsFromMeals();
            $this->syncAssignDiet($diet);

            return $diet;
        });

        return redirect()->route('diet.index')->withSuccess(__('message.save_form', ['form' => __('message.diet')]));
    }

    public function edit($id)
    {
        if (!auth()->user()->can('diet-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $data = Diet::with(['meals.foods.food', 'customer', 'categorydiet'])->findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.diet')]);
        $mealsData = $this->mealsPayload($data);
        $prefillUserId = null;
        $duplicateFrom = null;

        return view('diet.form', compact('data', 'id', 'pageTitle', 'mealsData', 'prefillUserId', 'duplicateFrom'));
    }

    public function update(DietRequest $request, $id)
    {
        if (!auth()->user()->can('diet-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $diet = Diet::findOrFail($id);

        DB::transaction(function () use ($request, $diet) {
            $diet->fill($this->dietAttributes($request))->save();
            $this->syncMeals($diet, $request->input('meals', []));
            $diet->recalculateTotalsFromMeals();
            $this->syncAssignDiet($diet);
        });

        return redirect()->route('diet.index')->withSuccess(__('message.update_form', ['form' => __('message.diet')]));
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('diet-delete')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $diet = Diet::findOrFail($id);
        $message = __('message.not_found_entry', ['name' => __('message.diet')]);
        $status = 'errors';

        if ($diet) {
            $diet->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.diet')]);
        }

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->with($status, $message);
    }

    public function duplicate($id)
    {
        if (!auth()->user()->can('diet-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $source = Diet::with(['meals.foods.food', 'categorydiet'])->findOrFail($id);
        $pageTitle = __('message.duplicate').' — '.$source->title;
        $data = $source->replicate(['slug', 'user_id']);
        $data->user_id = null;
        $data->title = $source->title.' ('.__('message.duplicate').')';
        $mealsData = $this->mealsPayload($source);
        $prefillUserId = null;
        $duplicateFrom = $source->id;
        $id = null;

        return view('diet.form', compact('data', 'id', 'pageTitle', 'mealsData', 'prefillUserId', 'duplicateFrom'));
    }

    public function pdf($id)
    {
        if (!auth()->user()->can('diet-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $diet = Diet::with(['meals.foods.food', 'customer', 'categorydiet'])->findOrFail($id);
        $pdf = Pdf::loadView('diet.pdf', compact('diet'))->setPaper('a4', 'portrait');

        $filename = 'diet-'.$diet->id.'-'.str_replace(' ', '-', $diet->title).'.pdf';

        return $pdf->download($filename);
    }

    protected function dietAttributes(Request $request): array
    {
        return [
            'title' => $request->title,
            'user_id' => $request->user_id ?: null,
            'categorydiet_id' => $request->categorydiet_id ?: null,
            'calories' => $request->calories ?? 0,
            'carbs' => $request->carbs ?? 0,
            'protein' => $request->protein ?? 0,
            'fat' => $request->fat ?? 0,
            'servings' => $request->servings ?? 0,
            'total_time' => $request->total_time,
            'status' => $request->status ?? 'active',
            'is_featured' => $request->is_featured ?? 'yes',
            'visibility' => $request->visibility ?? 'private',
            'is_premium' => $request->boolean('is_premium') ? 1 : 0,
            'ingredients' => null,
            'description' => null,
        ];
    }

    protected function syncMeals(Diet $diet, array $meals): void
    {
        $diet->meals()->each(function (DietMeal $meal) {
            $meal->foods()->delete();
            $meal->delete();
        });

        foreach (array_values($meals) as $index => $mealData) {
            $name = trim($mealData['name'] ?? '');
            if ($name === '') {
                continue;
            }

            $meal = DietMeal::create([
                'diet_id' => $diet->id,
                'name' => $name,
                'sort_order' => $index,
            ]);

            $foods = $mealData['foods'] ?? [];
            foreach (array_values($foods) as $fIndex => $foodRow) {
                $foodId = (int) ($foodRow['food_id'] ?? 0);
                $grams = (float) ($foodRow['grams'] ?? 0);
                if ($foodId <= 0 || $grams <= 0 || !Food::whereKey($foodId)->exists()) {
                    continue;
                }

                DietMealFood::create([
                    'diet_meal_id' => $meal->id,
                    'food_id' => $foodId,
                    'grams' => $grams,
                    'sort_order' => $fIndex,
                ]);
            }
        }
    }

    protected function syncAssignDiet(Diet $diet): void
    {
        AssignDiet::where('diet_id', $diet->id)->delete();

        if ($diet->user_id) {
            AssignDiet::create([
                'user_id' => $diet->user_id,
                'diet_id' => $diet->id,
            ]);
        }
    }

    protected function defaultMeals(): array
    {
        return [
            ['name' => __('message.breakfast'), 'foods' => []],
            ['name' => __('message.lunch'), 'foods' => []],
            ['name' => __('message.dinner'), 'foods' => []],
        ];
    }

    protected function mealsPayload(Diet $diet): array
    {
        if ($diet->meals->isEmpty()) {
            return $this->defaultMeals();
        }

        return $diet->meals->map(function (DietMeal $meal) {
            return [
                'name' => $meal->name,
                'foods' => $meal->foods->map(function (DietMealFood $item) {
                    $food = $item->food;
                    return [
                        'food_id' => $item->food_id,
                        'grams' => $item->grams,
                        'name' => $food->name ?? '',
                        'image_url' => $food->image_url ?? asset('images/file.png'),
                        'calories' => (float) ($food->calories ?? 0),
                        'carbs' => (float) ($food->carbs ?? 0),
                        'protein' => (float) ($food->protein ?? 0),
                        'fat' => (float) ($food->fat ?? 0),
                        'servings' => (float) ($food->servings ?? 100),
                    ];
                })->values()->all(),
            ];
        })->values()->all();
    }
}
