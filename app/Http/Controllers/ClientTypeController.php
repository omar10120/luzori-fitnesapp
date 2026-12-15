<?php

namespace App\Http\Controllers;

use App\DataTables\ClientTypeDataTable;
use App\Helpers\AuthHelper;
use App\Models\ClientType;
use Illuminate\Http\Request;

class ClientTypeController extends Controller
{
    public function index(ClientTypeDataTable $dataTable)
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }
        $pageTitle = __('message.client_types');
        $assets = ['data-table'];
        $headerAction = $auth_user->can('user-add')
            ? '<a href="'.route('client-type.create').'" class="btn btn-sm btn-dark text-warning">+ '.__('message.create').'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        $pageTitle = __('message.add_form_title', ['form' => __('message.client_type')]);

        return view('client_type.form', compact('pageTitle'));
    }

    public function store(Request $request)
    {
        ClientType::create($this->validated($request));

        return redirect()->route('client-type.index')->withSuccess(__('message.save_form', ['form' => __('message.client_type')]));
    }

    public function edit($id)
    {
        $data = ClientType::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.client_type')]);

        return view('client_type.form', compact('data', 'id', 'pageTitle'));
    }

    public function update(Request $request, $id)
    {
        ClientType::findOrFail($id)->fill($this->validated($request))->save();

        return redirect()->route('client-type.index')->withSuccess(__('message.update_form', ['form' => __('message.client_type')]));
    }

    public function destroy($id)
    {
        ClientType::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.client_type')]);
        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'nullable|in:active,inactive',
        ]);
        $data['status'] = $data['status'] ?? 'active';

        return $data;
    }
}
