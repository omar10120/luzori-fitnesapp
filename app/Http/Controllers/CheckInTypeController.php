<?php

namespace App\Http\Controllers;

use App\DataTables\CheckInTypeDataTable;
use App\Helpers\AuthHelper;
use App\Models\CheckInType;
use Illuminate\Http\Request;

class CheckInTypeController extends Controller
{
    public function index(CheckInTypeDataTable $dataTable)
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }
        $pageTitle = __('message.check_in_types');
        $assets = ['data-table'];
        $headerAction = $auth_user->can('user-add')
            ? '<a href="'.route('check-in-type.create').'" class="btn btn-sm btn-dark">+ '.__('message.create').'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        $pageTitle = __('message.add_form_title', ['form' => __('message.check_in_type')]);

        return view('check_in_type.form', compact('pageTitle'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name_ar' => 'nullable|string|max:255',
            'name_en' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);
        CheckInType::create($data);

        return redirect()->route('check-in-type.index')->withSuccess(__('message.save_form', ['form' => __('message.check_in_type')]));
    }

    public function edit($id)
    {
        $data = CheckInType::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.check_in_type')]);

        return view('check_in_type.form', compact('data', 'id', 'pageTitle'));
    }

    public function update(Request $request, $id)
    {
        $row = CheckInType::findOrFail($id);
        $row->fill($request->validate([
            'name_ar' => 'nullable|string|max:255',
            'name_en' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]))->save();

        return redirect()->route('check-in-type.index')->withSuccess(__('message.update_form', ['form' => __('message.check_in_type')]));
    }

    public function destroy($id)
    {
        CheckInType::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.check_in_type')]);
        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }
}
