<?php

namespace App\Http\Controllers;

use App\DataTables\WorkoutTypeDataTable;
use App\Helpers\AuthHelper;
use App\Http\Requests\WorkoutTypeRequest;
use App\Models\WorkoutType;

class WorkoutTypeController extends Controller
{
    public function index(WorkoutTypeDataTable $dataTable)
    {
        $pageTitle = __('message.exercise_types');
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('workouttype-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $assets = ['data-table'];
        $headerAction = $auth_user->can('workouttype-add')
            ? '<a href="'.route('workouttype.create').'" class="btn btn-sm btn-dark" role="button">+ '.__('message.create').'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        if (!auth()->user()->can('workouttype-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.add_form_title', ['form' => __('message.exercise_types')]);

        return view('workouttype.form', compact('pageTitle'));
    }

    public function store(WorkoutTypeRequest $request)
    {
        if (!auth()->user()->can('workouttype-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $workouttype = WorkoutType::create($request->only(['name_ar', 'name_en', 'title', 'status']));
        if ($request->hasFile('workouttype_image')) {
            storeMediaFile($workouttype, $request->file('workouttype_image'), 'workouttype_image');
        }

        return redirect()->route('workouttype.index')->withSuccess(__('message.save_form', ['form' => __('message.exercise_types')]));
    }

    public function show($id)
    {
        return WorkoutType::findOrFail($id);
    }

    public function edit($id)
    {
        if (!auth()->user()->can('workouttype-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $data = WorkoutType::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.exercise_types')]);

        return view('workouttype.form', compact('data', 'id', 'pageTitle'));
    }

    public function update(WorkoutTypeRequest $request, $id)
    {
        if (!auth()->user()->can('workouttype-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $workouttype = WorkoutType::findOrFail($id);
        $workouttype->fill($request->only(['name_ar', 'name_en', 'title', 'status']))->save();

        if ($request->hasFile('workouttype_image')) {
            $workouttype->clearMediaCollection('workouttype_image');
            $workouttype->addMediaFromRequest('workouttype_image')->toMediaCollection('workouttype_image');
        }

        return redirect()->route('workouttype.index')->withSuccess(__('message.update_form', ['form' => __('message.exercise_types')]));
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('workouttype-delete')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        WorkoutType::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.exercise_types')]);

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }
}
