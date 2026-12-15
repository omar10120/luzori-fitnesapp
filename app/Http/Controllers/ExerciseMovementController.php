<?php

namespace App\Http\Controllers;

use App\DataTables\ExerciseMovementDataTable;
use App\Helpers\AuthHelper;
use App\Http\Requests\ExerciseMovementRequest;
use App\Models\ExerciseMovement;

class ExerciseMovementController extends Controller
{
    public function index(ExerciseMovementDataTable $dataTable)
    {
        $pageTitle = __('message.exercise_movements');
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('workout-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $assets = ['data-table'];
        $headerAction = $auth_user->can('workout-add')
            ? '<a href="'.route('exercise-movement.create').'" class="btn btn-sm btn-dark" role="button">+ '.__('message.create').'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.add_form_title', ['form' => __('message.exercise_movements')]);

        return view('exercise_movement.form', compact('pageTitle'));
    }

    public function store(ExerciseMovementRequest $request)
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        ExerciseMovement::create($request->only(['name', 'status']));

        return redirect()->route('exercise-movement.index')
            ->withSuccess(__('message.save_form', ['form' => __('message.exercise_movements')]));
    }

    public function edit($id)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $data = ExerciseMovement::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.exercise_movements')]);

        return view('exercise_movement.form', compact('data', 'id', 'pageTitle'));
    }

    public function update(ExerciseMovementRequest $request, $id)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $row = ExerciseMovement::findOrFail($id);
        $row->fill($request->only(['name', 'status']))->save();

        return redirect()->route('exercise-movement.index')
            ->withSuccess(__('message.update_form', ['form' => __('message.exercise_movements')]));
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('workout-delete')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        ExerciseMovement::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.exercise_movements')]);

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }
}
