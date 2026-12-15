<?php

namespace App\Http\Controllers;

use App\DataTables\ReminderTypeDataTable;
use App\Helpers\AuthHelper;
use App\Models\ReminderType;
use Illuminate\Http\Request;

class ReminderTypeController extends Controller
{
    public function index(ReminderTypeDataTable $dataTable)
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }
        $pageTitle = __('message.reminder_types');
        $assets = ['data-table'];
        $headerAction = $auth_user->can('user-add')
            ? '<a href="'.route('reminder-type.create').'" class="btn btn-sm btn-dark text-warning">+ '.__('message.create').'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        $pageTitle = __('message.add_form_title', ['form' => __('message.reminder_type')]);

        return view('reminder_type.form', compact('pageTitle'));
    }

    public function store(Request $request)
    {
        ReminderType::create($this->validated($request));

        return redirect()->route('reminder-type.index')->withSuccess(__('message.save_form', ['form' => __('message.reminder_type')]));
    }

    public function edit($id)
    {
        $data = ReminderType::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.reminder_type')]);

        return view('reminder_type.form', compact('data', 'id', 'pageTitle'));
    }

    public function update(Request $request, $id)
    {
        ReminderType::findOrFail($id)->fill($this->validated($request))->save();

        return redirect()->route('reminder-type.index')->withSuccess(__('message.update_form', ['form' => __('message.reminder_type')]));
    }

    public function destroy($id)
    {
        ReminderType::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.reminder_type')]);
        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'required|string|max:20',
            'status' => 'nullable|in:active,inactive',
        ]);
        $data['status'] = $data['status'] ?? 'active';

        return $data;
    }
}
