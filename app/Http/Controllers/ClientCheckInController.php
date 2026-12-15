<?php

namespace App\Http\Controllers;

use App\Helpers\AuthHelper;
use App\Models\CheckIn;
use App\Models\CheckInType;
use App\Models\ClientCheckInSchedule;
use App\Models\ClientGroup;
use App\Models\ClientInjury;
use App\Models\ClientMedicalCase;
use App\Models\ExerciseMovement;
use App\Models\Injure;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ClientCheckInController extends Controller
{
    public function all(Request $request)
    {
        $this->authorizeList();
        $pageTitle = __('message.all_check_ins');
        $from = $request->get('from');
        $to = $request->get('to');

        $rows = ClientCheckInSchedule::with(['client.clientGroup', 'checkIn', 'assignee'])
            ->when($from, function ($q) use ($from) {
                $q->where(function ($inner) use ($from) {
                    $inner->whereDate('due_at', '>=', $from)->orWhereDate('send_at', '>=', $from);
                });
            })
            ->when($to, function ($q) use ($to) {
                $q->where(function ($inner) use ($to) {
                    $inner->whereDate('due_at', '<=', $to)->orWhereDate('send_at', '<=', $to);
                });
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('client_check_in.all', compact('pageTitle', 'rows', 'from', 'to'));
    }

    public function quick(Request $request)
    {
        $this->authorizeList();
        $pageTitle = __('message.quick_view');
        $types = CheckInType::active()->orderBy('name_en')->get()->mapWithKeys(fn ($t) => [$t->id => $t->display_name]);
        $checkIns = CheckIn::active()->orderBy('name')->pluck('name', 'id');
        $clients = User::where('user_type', 'user')->orderBy('display_name')->get()
            ->mapWithKeys(fn ($u) => [$u->id => $u->id.' - '.$u->display_name]);

        $typeIds = $request->input('check_in_type_id', []);
        if (!is_array($typeIds)) {
            $typeIds = ($typeIds !== null && $typeIds !== '') ? [$typeIds] : [];
        }
        $typeIds = array_values(array_filter(array_map('intval', $typeIds)));

        $checkInIds = $request->input('check_in_id', []);
        if (!is_array($checkInIds)) {
            $checkInIds = ($checkInIds !== null && $checkInIds !== '') ? [$checkInIds] : [];
        }
        $checkInIds = array_values(array_filter(array_map('intval', $checkInIds)));

        $selectedClient = null;
        $subscriptionExpired = false;
        $medicalCases = collect();
        $injuries = collect();
        $rows = collect();

        if ($request->filled('user_id') && ($request->boolean('go') || $request->boolean('filter') || $request->has('user_id'))) {
            $selectedClient = User::with(['clientGroup', 'subscriptionPackage.package'])
                ->where('user_type', 'user')
                ->findOrFail((int) $request->user_id);

            $activeSub = Subscription::where('user_id', $selectedClient->id)
                ->where('status', config('constant.SUBSCRIPTION_STATUS.ACTIVE'))
                ->latest('id')
                ->first();
            $subscriptionExpired = !$activeSub || ($activeSub->subscription_end_date && Carbon::parse($activeSub->subscription_end_date)->isPast());

            $medicalCases = ClientMedicalCase::where('user_id', $selectedClient->id)->latest()->take(10)->get();
            $injuries = ClientInjury::with('injure')->where('user_id', $selectedClient->id)->latest()->take(10)->get();

            $rows = ClientCheckInSchedule::with(['client', 'checkIn.type', 'assignee'])
                ->where('user_id', $selectedClient->id)
                ->when($typeIds !== [], function ($q) use ($typeIds) {
                    $q->whereHas('checkIn', fn ($c) => $c->whereIn('check_in_type_id', $typeIds));
                })
                ->when($checkInIds !== [], fn ($q) => $q->whereIn('check_in_id', $checkInIds))
                ->orderByDesc('id')
                ->paginate(20)
                ->withQueryString();
        }

        $injures = Injure::active()->orderBy('name_en')->get()->mapWithKeys(fn ($i) => [$i->id => $i->display_name]);
        $movements = ExerciseMovement::active()->orderBy('name')->pluck('name', 'id');

        $diseaseOptions = [
            'Diabetes' => 'Diabetes',
            'Hypertension' => 'Hypertension',
            'Thyroid' => 'Thyroid',
            'Heart disease' => 'Heart disease',
            'Asthma' => 'Asthma',
            'Other' => 'Other',
        ];

        return view('client_check_in.quick', compact(
            'pageTitle',
            'types',
            'checkIns',
            'clients',
            'selectedClient',
            'subscriptionExpired',
            'medicalCases',
            'injuries',
            'rows',
            'injures',
            'movements',
            'diseaseOptions',
            'typeIds',
            'checkInIds'
        ));
    }

    public function client(Request $request, $tab = 'submitted')
    {
        $this->authorizeList();
        $tab = in_array($tab, ['submitted', 'upcoming', 'unsubmitted'], true) ? $tab : 'submitted';
        $pageTitle = __('message.client_check_ins_'.$tab);
        $groups = ClientGroup::active()->orderBy('name')->pluck('name', 'id');
        $checkIns = CheckIn::active()->orderBy('name')->pluck('name', 'id');

        $query = ClientCheckInSchedule::with([
            'client.clientGroup',
            'client.subscriptionPackage.package',
            'checkIn.relatedProgram',
            'assignee',
            'label',
        ])->where('status', $tab);

        if ($request->filled('q')) {
            $term = $request->q;
            $query->whereHas('client', function ($c) use ($term) {
                $c->where('display_name', 'like', "%{$term}%")
                    ->orWhere('phone_number', 'like', "%{$term}%")
                    ->orWhere('id', $term);
            });
        }
        if ($request->filled('client_group_id')) {
            $query->whereHas('client', fn ($c) => $c->where('client_group_id', $request->client_group_id));
        }
        if ($request->filled('check_in_id')) {
            $query->where('check_in_id', $request->check_in_id);
        }

        $rows = $query->orderByDesc('id')->paginate(20)->withQueryString();

        return view('client_check_in.client', compact('pageTitle', 'rows', 'tab', 'groups', 'checkIns'));
    }

    public function store(Request $request)
    {
        $this->authorizeList();
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'check_in_id' => 'required|exists:check_ins,id',
            'status' => 'nullable|in:upcoming,submitted,unsubmitted,cancelled',
            'due_at' => 'nullable|date',
            'next_check_in_at' => 'nullable|date',
            'send_at' => 'nullable|date',
            'team_note' => 'nullable|string',
            'note' => 'nullable|string',
        ]);

        $checkIn = CheckIn::findOrFail($data['check_in_id']);
        $due = isset($data['due_at']) ? Carbon::parse($data['due_at']) : now()->addDays(max(1, (int) $checkIn->request_every_days));

        ClientCheckInSchedule::create([
            'user_id' => $data['user_id'],
            'check_in_id' => $data['check_in_id'],
            'assigned_by' => auth()->id(),
            'status' => $data['status'] ?? 'upcoming',
            'due_at' => $due,
            'next_check_in_at' => $data['next_check_in_at'] ?? $due->copy()->addDays(max(1, (int) $checkIn->request_every_days)),
            'send_at' => $data['send_at'] ?? now(),
            'team_note' => $data['team_note'] ?? null,
            'note' => $data['note'] ?? null,
        ]);

        return redirect()->back()->withSuccess(__('message.save_form', ['form' => __('message.client_check_in')]));
    }

    public function markSubmitted($id)
    {
        $this->authorizeList();
        $row = ClientCheckInSchedule::findOrFail($id);
        $row->fill([
            'status' => 'submitted',
            'submitted_at' => now(),
        ])->save();

        \App\Models\PlanEndRequest::where('schedule_id', $row->id)
            ->where('status', 'upcoming')
            ->update([
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

        return redirect()->back()->withSuccess(__('message.check_in_marked_submitted'));
    }

    public function destroy($id)
    {
        $this->authorizeList();
        ClientCheckInSchedule::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.client_check_in')]);
        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }

    protected function authorizeList(): void
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            abort(403, __('message.permission_denied_for_account'));
        }
    }
}
