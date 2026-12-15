<?php

namespace App\Http\Controllers;

use App\DataTables\BodyPartDataTable;
use App\Helpers\AuthHelper;
use App\Http\Requests\BodyPartRequest;
use App\Models\BodyPart;

class BodyPartController extends Controller
{
    public function index(BodyPartDataTable $dataTable)
    {
        $pageTitle = __('message.exercise_muscles');
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('bodyparts-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $assets = ['data-table'];
        $headerAction = $auth_user->can('bodyparts-add')
            ? '<a href="'.route('bodypart.create').'" class="btn btn-sm btn-dark" role="button">+ '.__('message.create').'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        if (!auth()->user()->can('bodyparts-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.add_form_title', ['form' => __('message.exercise_muscles')]);

        return view('bodypart.form', compact('pageTitle'));
    }

    public function store(BodyPartRequest $request)
    {
        if (!auth()->user()->can('bodyparts-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $bodypart = BodyPart::create($request->only(['name_ar', 'name_en', 'title', 'status']));
        if ($request->hasFile('bodypart_image')) {
            storeMediaFile($bodypart, $request->file('bodypart_image'), 'bodypart_image');
        }

        return redirect()->route('bodypart.index')->withSuccess(__('message.save_form', ['form' => __('message.exercise_muscles')]));
    }

    public function show($id)
    {
        return BodyPart::findOrFail($id);
    }

    public function edit($id)
    {
        if (!auth()->user()->can('bodyparts-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $data = BodyPart::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.exercise_muscles')]);

        return view('bodypart.form', compact('data', 'id', 'pageTitle'));
    }

    public function update(BodyPartRequest $request, $id)
    {
        if (!auth()->user()->can('bodyparts-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $bodypart = BodyPart::findOrFail($id);
        $bodypart->fill($request->only(['name_ar', 'name_en', 'title', 'status']))->save();

        if ($request->hasFile('bodypart_image')) {
            $bodypart->clearMediaCollection('bodypart_image');
            $bodypart->addMediaFromRequest('bodypart_image')->toMediaCollection('bodypart_image');
        }

        return redirect()->route('bodypart.index')->withSuccess(__('message.update_form', ['form' => __('message.exercise_muscles')]));
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('bodyparts-delete')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $bodypart = BodyPart::findOrFail($id);
        $bodypart->delete();
        $message = __('message.delete_form', ['form' => __('message.exercise_muscles')]);

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }
}
