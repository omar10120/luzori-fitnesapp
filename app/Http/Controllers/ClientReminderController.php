<?php

namespace App\Http\Controllers;

use App\DataTables\ClientReminderDataTable;
use App\Helpers\AuthHelper;
use App\Http\Requests\ClientReminderRequest;
use App\Models\ClientReminder;
use App\Models\ReminderType;
use App\Models\User;

class ClientReminderController extends Controller
{
    public function index(ClientReminderDataTable $dataTable)
    {
        $pageTitle = __('message.client_reminders');
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $assets = ['data-table'];
        $headerAction = $auth_user->can('user-add')
            ? '<a href="'.route('client-reminder.create').'" class="btn btn-sm btn-dark" role="button">+ '.__('message.add_form_title', ['form' => __('message.client_reminder')]).'</a>'
            : '';

        $staff = User::where('user_type', '!=', 'user')->where('status', 'active')->orderBy('display_name')->pluck('display_name', 'id');
        $specialLists = ClientReminder::query()->whereNotNull('special_list')->where('special_list', '!=', '')->distinct()->orderBy('special_list')->pluck('special_list');
        $include_filter_file = view('client_reminder.filters', compact('staff', 'specialLists'))->render();

        return $dataTable->render('global.datatable', compact(
            'pageTitle',
            'auth_user',
            'assets',
            'headerAction',
            'include_filter_file'
        ));
    }

    public function create()
    {
        if (!auth()->user()->can('user-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.add_form_title', ['form' => __('message.client_reminder')]);
        $clients = User::where('user_type', 'user')->where('status', 'active')->orderBy('display_name')->pluck('display_name', 'id');
        $staff = User::where('user_type', '!=', 'user')->where('status', 'active')->orderBy('display_name')->pluck('display_name', 'id');
        $reminderTypes = ReminderType::active()->orderBy('name')->pluck('name', 'id');

        $selectedUserId = request('user_id');

        return view('client_reminder.form', compact('pageTitle', 'clients', 'staff', 'reminderTypes', 'selectedUserId'));
    }

    public function store(ClientReminderRequest $request)
    {
        if (!auth()->user()->can('user-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        ClientReminder::create($request->only([
            'user_id',
            'schedule_type',
            'reminder_type_id',
            'reminder_date',
            'reminder_time',
            'repeat_every',
            'special_list',
            'note',
            'status',
            'assigned_to',
        ]) + [
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('client-reminder.index')
            ->withSuccess(__('message.save_form', ['form' => __('message.client_reminder')]));
    }

    public function edit($id)
    {
        if (!auth()->user()->can('user-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $data = ClientReminder::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.client_reminder')]);
        $clients = User::where('user_type', 'user')->where('status', 'active')->orderBy('display_name')->pluck('display_name', 'id');
        $staff = User::where('user_type', '!=', 'user')->where('status', 'active')->orderBy('display_name')->pluck('display_name', 'id');
        $reminderTypes = ReminderType::active()->orderBy('name')->pluck('name', 'id');

        return view('client_reminder.form', compact('data', 'id', 'pageTitle', 'clients', 'staff', 'reminderTypes'));
    }

    public function update(ClientReminderRequest $request, $id)
    {
        if (!auth()->user()->can('user-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $row = ClientReminder::findOrFail($id);
        $row->fill($request->only([
            'user_id',
            'schedule_type',
            'reminder_type_id',
            'reminder_date',
            'reminder_time',
            'repeat_every',
            'special_list',
            'note',
            'status',
            'assigned_to',
        ]))->save();

        return redirect()->route('client-reminder.index')
            ->withSuccess(__('message.update_form', ['form' => __('message.client_reminder')]));
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('user-delete')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $row = ClientReminder::findOrFail($id);
        $row->delete();

        $message = __('message.delete_form', ['form' => __('message.client_reminder')]);
        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }
}
