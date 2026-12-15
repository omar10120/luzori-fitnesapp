<?php

namespace App\Http\Controllers;

use App\DataTables\ClientAppRequestDataTable;
use App\Helpers\AuthHelper;
use App\Models\ClientAppRequest;
use App\Models\ClientGroup;
use App\Models\User;
use Illuminate\Http\Request;

class ClientAppRequestController extends Controller
{
    public function index(ClientAppRequestDataTable $dataTable)
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $type = request('request_type', 'workout');
        if (!in_array($type, ['workout', 'diet'], true)) {
            $type = 'workout';
        }

        $pageTitle = $type === 'diet'
            ? __('message.change_meal')
            : __('message.request_type_workout');

        $assets = ['data-table'];
        $headerAction = $auth_user->can('user-add')
            ? '<a href="'.route('client-app-request.create', ['request_type' => $type]).'" class="btn btn-sm btn-dark text-warning">+ '.__('message.create').'</a>'
            : '';

        $clients = User::where('user_type', 'user')->where('status', 'active')->orderBy('display_name')->pluck('display_name', 'id');
        $groups = ClientGroup::active()->orderBy('name')->pluck('name', 'id');
        $include_filter_file = view('client_app_request.filters', compact('type', 'clients', 'groups'))->render();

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
        $pageTitle = __('message.add_form_title', ['form' => __('message.client_app_request')]);
        $clients = User::where('user_type', 'user')->where('status', 'active')->orderBy('display_name')->pluck('display_name', 'id');
        $defaultType = in_array(request('request_type'), ['workout', 'diet'], true) ? request('request_type') : 'workout';

        return view('client_app_request.form', compact('pageTitle', 'clients', 'defaultType'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        ClientAppRequest::create($data);

        return redirect()->route('client-app-request.index', ['request_type' => $data['request_type']])
            ->withSuccess(__('message.save_form', ['form' => __('message.client_app_request')]));
    }

    public function edit($id)
    {
        $data = ClientAppRequest::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.client_app_request')]);
        $clients = User::where('user_type', 'user')->where('status', 'active')->orderBy('display_name')->pluck('display_name', 'id');
        $defaultType = $data->request_type;

        return view('client_app_request.form', compact('data', 'id', 'pageTitle', 'clients', 'defaultType'));
    }

    public function update(Request $request, $id)
    {
        $data = $this->validated($request);
        ClientAppRequest::findOrFail($id)->fill($data)->save();

        return redirect()->route('client-app-request.index', ['request_type' => $data['request_type']])
            ->withSuccess(__('message.update_form', ['form' => __('message.client_app_request')]));
    }

    public function markRead($id)
    {
        $row = ClientAppRequest::findOrFail($id);
        $row->is_read = true;
        $row->save();

        return redirect()->back()->withSuccess(__('message.marked_as_read'));
    }

    public function destroy($id)
    {
        $row = ClientAppRequest::findOrFail($id);
        $type = $row->request_type;
        $row->delete();
        $message = __('message.delete_form', ['form' => __('message.client_app_request')]);
        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->route('client-app-request.index', ['request_type' => $type])->withSuccess($message);
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'request_type' => 'required|in:workout,diet',
            'exercise_name' => 'nullable|string|max:255',
            'meal_name' => 'nullable|string|max:255',
            'reason' => 'nullable|string',
            'workout_ref' => 'nullable|string|max:255',
            'status' => 'required|in:pending,approved,rejected,done',
            'note' => 'nullable|string',
            'is_read' => 'nullable|boolean',
        ]);
        $data['is_read'] = $request->boolean('is_read');

        return $data;
    }
}
