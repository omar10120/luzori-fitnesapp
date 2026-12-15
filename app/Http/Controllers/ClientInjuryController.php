<?php

namespace App\Http\Controllers;

use App\DataTables\ClientInjuryDataTable;
use App\Helpers\AuthHelper;
use App\Http\Requests\ClientInjuryRequest;
use App\Models\ClientInjury;
use App\Models\Injure;
use App\Models\User;
use Illuminate\Http\Request;

class ClientInjuryController extends Controller
{
    public function index(ClientInjuryDataTable $dataTable)
    {
        $pageTitle = __('message.client_injuries');
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('workout-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $assets = ['data-table'];
        $headerAction = $auth_user->can('workout-add')
            ? '<a href="'.route('client-injury.create').'" class="btn btn-sm btn-dark" role="button">+ '.__('message.add_injury').'</a>'
            : '';

        $injures = Injure::active()->orderBy('name_en')->get();
        $include_filter_file = view('client_injury.filters', compact('injures'))->render();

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
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.add_injury');
        $clients = User::where('user_type', 'user')->where('status', 'active')->orderBy('display_name')->pluck('display_name', 'id');
        $injures = Injure::active()->orderBy('name_en')->get()->mapWithKeys(fn ($i) => [$i->id => $i->display_name]);
        $prefillUserId = request('user_id');
        $redirectProfile = request('redirect') === 'profile';

        return view('client_injury.form', compact('pageTitle', 'clients', 'injures', 'prefillUserId', 'redirectProfile'));
    }

    public function store(ClientInjuryRequest $request)
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $row = ClientInjury::create($request->only([
            'user_id',
            'injure_id',
            'prevented_movements',
            'reassessment_date',
            'reassessment_status',
            'notes',
            'team_notes',
            'doctor_notes',
        ]));

        if ($request->get('redirect') === 'quick') {
            return redirect()->route('client-check-in.quick', ['user_id' => $row->user_id, 'go' => 1])
                ->withSuccess(__('message.save_form', ['form' => __('message.client_injuries')]));
        }

        if ($request->get('redirect') === 'profile') {
            return redirect()->route('users.show', [$row->user_id, 'injuries'])
                ->withSuccess(__('message.save_form', ['form' => __('message.client_injuries')]));
        }

        return redirect()->route('client-injury.index')
            ->withSuccess(__('message.save_form', ['form' => __('message.client_injuries')]));
    }

    public function edit($id)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $data = ClientInjury::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.client_injuries')]);
        $clients = User::where('user_type', 'user')->where('status', 'active')->orderBy('display_name')->pluck('display_name', 'id');
        $injures = Injure::active()->orderBy('name_en')->get()->mapWithKeys(fn ($i) => [$i->id => $i->display_name]);

        return view('client_injury.form', compact('data', 'id', 'pageTitle', 'clients', 'injures'));
    }

    public function update(ClientInjuryRequest $request, $id)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $row = ClientInjury::findOrFail($id);
        $row->fill($request->only([
            'user_id',
            'injure_id',
            'prevented_movements',
            'reassessment_date',
            'reassessment_status',
            'notes',
            'team_notes',
            'doctor_notes',
        ]))->save();

        return redirect()->route('client-injury.index')
            ->withSuccess(__('message.update_form', ['form' => __('message.client_injuries')]));
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('workout-delete')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $row = ClientInjury::findOrFail($id);
        $userId = $row->user_id;
        $row->delete();
        $message = __('message.delete_form', ['form' => __('message.client_injuries')]);

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        if (request('redirect') === 'profile' && $userId) {
            return redirect()->route('users.show', [$userId, 'injuries'])->withSuccess($message);
        }

        return redirect()->back()->withSuccess($message);
    }

    public function export(Request $request)
    {
        if (!auth()->user()->can('workout-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $query = ClientInjury::with(['client', 'injure'])->orderByDesc('id');

        if ($injureId = (int) $request->get('injure_id')) {
            $query->where('injure_id', $injureId);
        }
        if ($status = $request->get('reassessment_status')) {
            $query->where('reassessment_status', $status);
        }
        if ($date = $request->get('reassessment_date')) {
            $query->whereDate('reassessment_date', $date);
        }
        if ($from = $request->get('from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->get('to')) {
            $query->whereDate('created_at', '<=', $to);
        }
        if ($request->filled('subscription_status')) {
            $sub = $request->get('subscription_status');
            $query->whereHas('client', function ($q) use ($sub) {
                if ($sub === 'subscribed') {
                    $q->where('is_subscribe', 1);
                } elseif ($sub === 'not_subscribed') {
                    $q->where(function ($qq) {
                        $qq->where('is_subscribe', 0)->orWhereNull('is_subscribe');
                    });
                }
            });
        }

        $rows = $query->get();
        $filename = 'client-injuries-'.date('YmdHis').'.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['#', 'Client', 'Injury AR', 'Injury EN', 'Reassessment Date', 'Reassessment Status', 'Notes']);
            foreach ($rows as $i => $row) {
                fputcsv($out, [
                    $i + 1,
                    optional($row->client)->display_name,
                    optional($row->injure)->name_ar,
                    optional($row->injure)->name_en,
                    optional($row->reassessment_date)?->format('Y-m-d'),
                    $row->reassessment_status,
                    $row->notes,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
