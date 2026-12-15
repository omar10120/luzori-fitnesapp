<?php

namespace App\Http\Controllers;

use App\DataTables\ResistanceKeyDataTable;
use App\Helpers\AuthHelper;
use App\Http\Requests\ResistanceKeyRequest;
use App\Models\ResistanceKey;

class ResistanceKeyController extends Controller
{
    public function index(ResistanceKeyDataTable $dataTable)
    {
        $pageTitle = __('message.resistance_keys');
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('workout-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $assets = ['data-table'];
        $headerAction = $auth_user->can('workout-add')
            ? '<a href="'.route('resistance-key.create').'" class="btn btn-sm btn-dark" role="button">+ '.__('message.create').'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.resistance_key_form');

        return view('resistance_key.form', compact('pageTitle'));
    }

    public function store(ResistanceKeyRequest $request)
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        ResistanceKey::create($request->only(['name', 'value', 'status']));

        return redirect()
            ->route('resistance-key.index')
            ->withSuccess(__('message.save_form', ['form' => __('message.resistance_keys')]));
    }

    public function edit($id)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $data = ResistanceKey::findOrFail($id);
        $pageTitle = __('message.resistance_key_form');

        return view('resistance_key.form', compact('data', 'id', 'pageTitle'));
    }

    public function update(ResistanceKeyRequest $request, $id)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $row = ResistanceKey::findOrFail($id);
        $row->fill($request->only(['name', 'value', 'status']))->save();

        return redirect()
            ->route('resistance-key.index')
            ->withSuccess(__('message.update_form', ['form' => __('message.resistance_keys')]));
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('workout-delete')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        ResistanceKey::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.resistance_keys')]);

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }
}
