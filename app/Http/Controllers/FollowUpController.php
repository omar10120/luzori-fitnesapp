<?php

namespace App\Http\Controllers;

use App\DataTables\ClientFollowUpDataTable;
use App\Helpers\AuthHelper;
use App\Models\ClientCall;
use App\Models\ClientFollowUp;
use App\Models\ClientGroup;
use App\Models\ClientNote;
use App\Models\User;
use Illuminate\Http\Request;

class FollowUpController extends Controller
{
    public function index(ClientFollowUpDataTable $dataTable)
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.follow_up');
        $assets = ['data-table'];
        $groups = ClientGroup::active()->orderBy('name')->pluck('name', 'id');
        $include_filter_file = view('follow_up.filters', compact('groups'))->render();

        return $dataTable->render('global.datatable', compact(
            'pageTitle',
            'auth_user',
            'assets',
            'include_filter_file'
        ));
    }

    public function send($userId)
    {
        $user = User::where('user_type', 'user')->findOrFail($userId);
        ClientFollowUp::firstOrCreate(
            ['user_id' => $user->id],
            [
                'status' => 'waiting',
                'agent_id' => auth()->id(),
                'note' => $user->note,
            ]
        );

        return redirect()->route('follow-up.index')
            ->withSuccess(__('message.sent_to_follow_up'));
    }

    public function storeNote(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'contact_method' => 'nullable|in:call,whatsapp,sms,email,other',
            'contact_date' => 'nullable|date',
            'status' => 'nullable|in:waiting,contacted,done,cancelled',
            'mobile_device' => 'nullable|string|max:100',
            'minutes' => 'nullable|integer|min:0',
            'note' => 'nullable|string',
        ]);

        $data['agent_id'] = auth()->id();
        $data['contact_date'] = $data['contact_date'] ?? now();
        $data['status'] = $data['status'] ?? 'contacted';

        ClientNote::create($data);

        $followUp = ClientFollowUp::firstOrCreate(
            ['user_id' => $data['user_id']],
            ['status' => 'waiting', 'agent_id' => auth()->id()]
        );

        $followUp->fill([
            'contact_method' => $data['contact_method'] ?? $followUp->contact_method,
            'status' => $data['status'],
            'last_contact_at' => $data['contact_date'],
            'mobile_device' => $data['mobile_device'] ?? $followUp->mobile_device,
            'minutes' => $data['minutes'] ?? $followUp->minutes,
            'note' => $data['note'] ?? $followUp->note,
            'agent_id' => auth()->id(),
        ])->save();

        if (!empty($data['note'])) {
            User::where('id', $data['user_id'])->update(['note' => $data['note']]);
        }

        if ($request->ajax()) {
            return response()->json(['status' => true, 'message' => __('message.save_form', ['form' => __('message.client_note')])]);
        }

        return redirect()->back()->withSuccess(__('message.save_form', ['form' => __('message.client_note')]));
    }

    public function storeCall(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'note' => 'nullable|string',
            'call_date' => 'nullable|date',
            'minutes' => 'nullable|integer|min:0',
            'sections' => 'nullable|string|max:255',
        ]);

        $data['agent_id'] = auth()->id();
        $data['call_date'] = $data['call_date'] ?? now();
        ClientCall::create($data);

        ClientFollowUp::updateOrCreate(
            ['user_id' => $data['user_id']],
            [
                'contact_method' => 'call',
                'status' => 'contacted',
                'last_contact_at' => $data['call_date'],
                'minutes' => $data['minutes'] ?? null,
                'note' => $data['note'] ?? null,
                'agent_id' => auth()->id(),
            ]
        );

        if ($request->ajax()) {
            return response()->json(['status' => true, 'message' => __('message.save_form', ['form' => __('message.client_call')])]);
        }

        return redirect()->back()->withSuccess(__('message.save_form', ['form' => __('message.client_call')]));
    }

    public function calls($userId)
    {
        $user = User::findOrFail($userId);
        $calls = ClientCall::with('agent')->where('user_id', $userId)->orderByDesc('id')->get();

        return response()->json([
            'status' => true,
            'client' => $user->display_name,
            'html' => view('follow_up.calls_table', compact('calls', 'user'))->render(),
        ]);
    }

    public function destroy($id)
    {
        ClientFollowUp::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.follow_up')]);
        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }
}
