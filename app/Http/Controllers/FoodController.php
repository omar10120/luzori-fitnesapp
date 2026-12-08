<?php

namespace App\Http\Controllers;

use App\Helpers\AuthHelper;
use App\Http\Requests\FoodRequest;
use App\Models\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    public function index()
    {
        $pageTitle = __('message.food_gallery');
        $auth_user = AuthHelper::authSession();

        if (!$auth_user->can('foodgallery-list')) {
            return back()->withErrors(__('message.permission_denied_for_account'));
        }

        $foods = Food::latest()->get();

        $headerAction = $auth_user->can('foodgallery-add')
            ? '<button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#foodUploadModal">'
                . __('message.add_form_title', ['form' => __('message.food')]) . '</button>'
            : '';

        return view('foodgallery.index', compact('pageTitle', 'auth_user', 'foods', 'headerAction'));
    }

    public function store(FoodRequest $request)
    {
        if (!auth()->user()->can('foodgallery-add')) {
            return back()->withErrors(__('message.permission_denied_for_account'));
        }

        $food = Food::create($request->only([
            'name', 'calories', 'carbs', 'protein', 'fat', 'servings',
        ]));

        if ($request->hasFile('food_image')) {
            storeMediaFile($food, $request->file('food_image'), 'food_image');
        }

        if ($request->ajax()) {
            return response()->json([
                'status' => true,
                'message' => __('message.save_form', ['form' => __('message.food')]),
                'data' => $this->foodPayload($food),
            ]);
        }

        return redirect()->route('foodgallery.index')
            ->withSuccess(__('message.save_form', ['form' => __('message.food')]));
    }

    public function update(FoodRequest $request, $id)
    {
        if (!auth()->user()->can('foodgallery-edit')) {
            return back()->withErrors(__('message.permission_denied_for_account'));
        }

        $food = Food::findOrFail($id);
        $food->update($request->only([
            'name', 'calories', 'carbs', 'protein', 'fat', 'servings',
        ]));

        if ($request->hasFile('food_image')) {
            $food->clearMediaCollection('food_image');
            $food->addMediaFromRequest('food_image')->toMediaCollection('food_image');
        }

        return redirect()->route('foodgallery.index')
            ->withSuccess(__('message.update_form', ['form' => __('message.food')]));
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('foodgallery-delete')) {
            return back()->withErrors(__('message.permission_denied_for_account'));
        }

        $food = Food::findOrFail($id);
        $food->clearMediaCollection('food_image');
        $food->delete();

        $message = __('message.delete_form', ['form' => __('message.food')]);

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->with('success', $message);
    }

    public function listJson(Request $request)
    {
        $foods = Food::latest()->get()->map(fn ($food) => $this->foodPayload($food));

        return response()->json(['status' => true, 'data' => $foods]);
    }

    protected function foodPayload(Food $food): array
    {
        return [
            'id' => $food->id,
            'name' => $food->name,
            'calories' => (float) $food->calories,
            'carbs' => (float) $food->carbs,
            'protein' => (float) $food->protein,
            'fat' => (float) $food->fat,
            'servings' => (float) $food->servings,
            'image_url' => $food->image_url,
        ];
    }
}
