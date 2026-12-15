<?php

namespace App\Http\Controllers;

use App\DataTables\ResistanceTechniqueDataTable;
use App\Helpers\AuthHelper;
use App\Http\Requests\ResistanceTechniqueRequest;
use App\Models\ResistanceTechnique;

class ResistanceTechniqueController extends Controller
{
    public function index(ResistanceTechniqueDataTable $dataTable)
    {
        $pageTitle = __('message.resistance_techniques');
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('workout-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $assets = ['data-table'];
        $headerAction = $auth_user->can('workout-add')
            ? '<a href="'.route('resistance-technique.create').'" class="btn btn-sm btn-dark" role="button">+ '.__('message.create').'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.resistance_technique_form');

        return view('resistance_technique.form', compact('pageTitle'));
    }

    public function store(ResistanceTechniqueRequest $request)
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        ResistanceTechnique::create($request->only(['name', 'description', 'has_value', 'status']));

        return redirect()
            ->route('resistance-technique.index')
            ->withSuccess(__('message.save_form', ['form' => __('message.resistance_techniques')]));
    }

    public function edit($id)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $data = ResistanceTechnique::findOrFail($id);
        $pageTitle = __('message.resistance_technique_form');

        return view('resistance_technique.form', compact('data', 'id', 'pageTitle'));
    }

    public function update(ResistanceTechniqueRequest $request, $id)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $row = ResistanceTechnique::findOrFail($id);
        $row->fill($request->only(['name', 'description', 'has_value', 'status']))->save();

        return redirect()
            ->route('resistance-technique.index')
            ->withSuccess(__('message.update_form', ['form' => __('message.resistance_techniques')]));
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('workout-delete')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $row = ResistanceTechnique::findOrFail($id);
        $row->delete();
        $message = __('message.delete_form', ['form' => __('message.resistance_techniques')]);

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }
}
