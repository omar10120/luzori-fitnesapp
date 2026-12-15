<?php

namespace App\Http\Controllers;

use App\DataTables\ExerciseJointDataTable;
use App\Helpers\AuthHelper;
use App\Http\Requests\ExerciseJointRequest;
use App\Models\ExerciseJoint;

class ExerciseJointController extends Controller
{
    public function index(ExerciseJointDataTable $dataTable)
    {
        $pageTitle = __('message.exercise_joints');
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('workout-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $assets = ['data-table'];
        $headerAction = $auth_user->can('workout-add')
            ? '<a href="'.route('exercise-joint.create').'" class="btn btn-sm btn-dark" role="button">+ '.__('message.create').'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.add_form_title', ['form' => __('message.exercise_joints')]);

        return view('exercise_joint.form', compact('pageTitle'));
    }

    public function store(ExerciseJointRequest $request)
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        ExerciseJoint::create($request->only(['name_ar', 'name_en', 'status']));

        return redirect()->route('exercise-joint.index')
            ->withSuccess(__('message.save_form', ['form' => __('message.exercise_joints')]));
    }

    public function edit($id)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $data = ExerciseJoint::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.exercise_joints')]);

        return view('exercise_joint.form', compact('data', 'id', 'pageTitle'));
    }

    public function update(ExerciseJointRequest $request, $id)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $row = ExerciseJoint::findOrFail($id);
        $row->fill($request->only(['name_ar', 'name_en', 'status']))->save();

        return redirect()->route('exercise-joint.index')
            ->withSuccess(__('message.update_form', ['form' => __('message.exercise_joints')]));
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('workout-delete')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        ExerciseJoint::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.exercise_joints')]);

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }
}
