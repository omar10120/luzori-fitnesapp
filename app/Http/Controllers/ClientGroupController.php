<?php

namespace App\Http\Controllers;

use App\DataTables\ClientGroupDataTable;
use App\Helpers\AuthHelper;
use App\Models\ClientGroup;
use Illuminate\Http\Request;

class ClientGroupController extends Controller
{
    public function index(ClientGroupDataTable $dataTable)
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }
        $pageTitle = __('message.clients_groups');
        $assets = ['data-table'];
        $headerAction = $auth_user->can('user-add')
            ? '<a href="'.route('client-group.create').'" class="btn btn-sm btn-dark text-warning">+ '.__('message.create').'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        $pageTitle = __('message.add_form_title', ['form' => __('message.client_group')]);

        return view('client_group.form', compact('pageTitle'));
    }

    public function store(Request $request)
    {
        ClientGroup::create($this->validated($request));

        return redirect()->route('client-group.index')->withSuccess(__('message.save_form', ['form' => __('message.client_group')]));
    }

    public function edit($id)
    {
        $data = ClientGroup::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.client_group')]);

        return view('client_group.form', compact('data', 'id', 'pageTitle'));
    }

    public function update(Request $request, $id)
    {
        ClientGroup::findOrFail($id)->fill($this->validated($request))->save();

        return redirect()->route('client-group.index')->withSuccess(__('message.update_form', ['form' => __('message.client_group')]));
    }

    public function destroy($id)
    {
        ClientGroup::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.client_group')]);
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
