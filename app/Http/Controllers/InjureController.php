<?php

namespace App\Http\Controllers;

use App\DataTables\InjureDataTable;
use App\Helpers\AuthHelper;
use App\Http\Requests\InjureRequest;
use App\Models\Injure;

class InjureController extends Controller
{
    public function index(InjureDataTable $dataTable)
    {
        $pageTitle = __('message.injures');
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('workout-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $assets = ['data-table'];
        $headerAction = $auth_user->can('workout-add')
            ? '<a href="'.route('injure.create').'" class="btn btn-sm btn-dark" role="button">+ '.__('message.create').'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.injure_form');

        return view('injure.form', compact('pageTitle'));
    }

    public function store(InjureRequest $request)
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        Injure::create($request->only(['name_ar', 'name_en', 'status']));

        return redirect()->route('injure.index')
            ->withSuccess(__('message.save_form', ['form' => __('message.injures')]));
    }

    public function edit($id)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $data = Injure::findOrFail($id);
        $pageTitle = __('message.injure_form');

        return view('injure.form', compact('data', 'id', 'pageTitle'));
    }

    public function update(InjureRequest $request, $id)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $row = Injure::findOrFail($id);
        $row->fill($request->only(['name_ar', 'name_en', 'status']))->save();

        return redirect()->route('injure.index')
            ->withSuccess(__('message.update_form', ['form' => __('message.injures')]));
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('workout-delete')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        Injure::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.injures')]);

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }
}
