<?php

namespace App\Http\Controllers;

use App\Helpers\AuthHelper;
use App\Models\Appointment;
use App\Models\AppointmentBranch;
use App\Models\ClientGroup;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.appointments');
        $branches = AppointmentBranch::active()->orderBy('name')->pluck('name', 'id');
        $groups = ClientGroup::active()->orderBy('name')->pluck('name', 'id');
        $doctors = User::where('user_type', '!=', 'user')->where('status', 'active')->orderBy('display_name')->pluck('display_name', 'id');
        $viewType = $request->get('type', 'week');
        $date = $request->get('date', now()->toDateString());

        return view('appointment.calendar', compact(
            'pageTitle',
            'branches',
            'groups',
            'doctors',
            'viewType',
            'date'
        ));
    }

    public function events(Request $request)
    {
        $query = Appointment::query()->with(['client', 'staff']);

        if ($request->filled('start')) {
            $query->where('starts_at', '>=', Carbon::parse($request->start)->subDay());
        }
        if ($request->filled('end')) {
            $query->where('starts_at', '<=', Carbon::parse($request->end)->addDay());
        }
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }
        if ($request->filled('client_group_id')) {
            $query->where('client_group_id', $request->client_group_id);
        }
        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($builder) use ($q) {
                $builder->whereHas('client', function ($client) use ($q) {
                    $client->where('id', $q)
                        ->orWhere('phone_number', 'like', "%{$q}%")
                        ->orWhere('display_name', 'like', "%{$q}%");
                })->orWhere('title', 'like', "%{$q}%");
            });
        }

        return response()->json(
            $query->orderBy('starts_at')->get()->map->toCalendarEvent()->values()
        );
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['created_by'] = auth()->id();
        $appointment = Appointment::create($data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => true,
                'message' => __('message.save_form', ['form' => __('message.appointment')]),
                'event' => $appointment->load(['client', 'staff'])->toCalendarEvent(),
            ]);
        }

        return redirect()->route('appointment.index')->withSuccess(__('message.save_form', ['form' => __('message.appointment')]));
    }

    public function update(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->fill($this->validated($request, $appointment->id))->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => true,
                'message' => __('message.update_form', ['form' => __('message.appointment')]),
                'event' => $appointment->fresh(['client', 'staff'])->toCalendarEvent(),
            ]);
        }

        return redirect()->route('appointment.index')->withSuccess(__('message.update_form', ['form' => __('message.appointment')]));
    }

    public function destroy($id)
    {
        Appointment::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.appointment')]);

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }

    public function next(Request $request)
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.next_appointments');
        $from = $request->get('from', now()->toDateString());
        $to = $request->get('to', now()->addMonth()->toDateString());
        $branches = AppointmentBranch::active()->orderBy('name')->pluck('name', 'id');
        $doctors = $this->doctors();

        $appointments = Appointment::with(['client', 'staff', 'branch'])
            ->whereDate('starts_at', '>=', $from)
            ->whereDate('starts_at', '<=', $to)
            ->where('status', '!=', 'cancelled')
            ->when($request->filled('staff_id'), fn ($q) => $q->where('staff_id', $request->staff_id))
            ->when($request->filled('branch_id'), fn ($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = $request->q;
                $q->where(function ($inner) use ($term) {
                    $inner->where('title', 'like', "%{$term}%")
                        ->orWhereHas('client', function ($client) use ($term) {
                            $client->where('display_name', 'like', "%{$term}%")
                                ->orWhere('phone_number', 'like', "%{$term}%")
                                ->orWhere('id', $term);
                        });
                });
            })
            ->orderBy('starts_at')
            ->get()
            ->groupBy(fn ($row) => optional($row->starts_at)->format('Y-m-d'));

        return view('appointment.next', compact('pageTitle', 'appointments', 'from', 'to', 'branches', 'doctors'));
    }

    public function available(Request $request)
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.available_appointments_report');
        $from = $request->get('from', now()->toDateString());
        $to = $request->get('to', now()->toDateString());
        $branchId = $request->get('branch_id');
        $staffId = $request->get('staff_id');

        $branches = AppointmentBranch::active()->orderBy('name')->pluck('name', 'id');
        $doctorsQuery = User::where('user_type', '!=', 'user')->where('status', 'active')->orderBy('display_name');
        if ($staffId) {
            $doctorsQuery->where('id', $staffId);
        }
        $doctors = $doctorsQuery->get(['id', 'display_name']);
        $doctorOptions = $doctors->pluck('display_name', 'id');

        $booked = Appointment::query()
            ->whereDate('starts_at', '>=', $from)
            ->whereDate('starts_at', '<=', $to)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->when($staffId, fn ($q) => $q->where('staff_id', $staffId))
            ->where('status', '!=', 'cancelled')
            ->get(['staff_id', 'starts_at', 'ends_at']);

        $doctorRows = $doctors->map(function ($doctor) use ($from, $to, $booked) {
            $slots = $this->availableSlotsForDoctor($doctor->id, $from, $to, $booked);

            return [
                'id' => $doctor->id,
                'name' => $doctor->display_name,
                'slots' => $slots,
                'count' => count($slots),
            ];
        })->filter(fn ($row) => $row['count'] > 0)->values();

        return view('appointment.available', compact(
            'pageTitle',
            'doctorRows',
            'from',
            'to',
            'branches',
            'doctorOptions',
            'staffId',
            'branchId'
        ));
    }

    public function report(Request $request)
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.appointments_report');
        $from = $request->get('from', now()->subMonth()->toDateString());
        $to = $request->get('to', now()->toDateString());
        $branches = AppointmentBranch::active()->orderBy('name')->pluck('name', 'id');
        $doctors = $this->doctors();

        $base = Appointment::query()
            ->when($request->filled('staff_id'), fn ($q) => $q->where('staff_id', $request->staff_id))
            ->when($request->filled('branch_id'), fn ($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status));

        $stats = [
            'today' => (clone $base)->whereDate('starts_at', now()->toDateString())->count(),
            'weekly' => (clone $base)->whereBetween('starts_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'monthly' => (clone $base)->whereBetween('starts_at', [now()->startOfMonth(), now()->endOfMonth()])->count(),
            'period' => (clone $base)->whereDate('starts_at', '>=', $from)->whereDate('starts_at', '<=', $to)->count(),
        ];

        $last7 = (clone $base)
            ->whereDate('starts_at', '>=', now()->subDays(6)->toDateString())
            ->whereDate('starts_at', '<=', now()->toDateString())
            ->with(['client', 'staff', 'branch'])
            ->orderByDesc('starts_at')
            ->get()
            ->groupBy(fn ($row) => optional($row->starts_at)->format('Y-m-d'));

        $last7Count = $last7->flatten()->count();

        return view('appointment.report', compact(
            'pageTitle',
            'from',
            'to',
            'stats',
            'last7',
            'last7Count',
            'branches',
            'doctors'
        ));
    }

    protected function doctors()
    {
        return User::where('user_type', '!=', 'user')->where('status', 'active')->orderBy('display_name')->pluck('display_name', 'id');
    }

    protected function availableSlotsForDoctor(int $doctorId, string $from, string $to, Collection $booked): array
    {
        $slots = [];
        $day = Carbon::parse($from)->startOfDay();
        $end = Carbon::parse($to)->startOfDay();

        while ($day->lte($end)) {
            $cursor = $day->copy()->setTime(8, 0);
            $endDay = $day->copy()->setTime(22, 0);
            while ($cursor < $endDay) {
                $slotEnd = $cursor->copy()->addMinutes(30);
                $taken = $booked->contains(function ($row) use ($doctorId, $cursor, $slotEnd) {
                    if ((int) $row->staff_id !== $doctorId) {
                        return false;
                    }
                    $start = Carbon::parse($row->starts_at);
                    $endAt = Carbon::parse($row->ends_at ?: $start->copy()->addMinutes(30));

                    return $start < $slotEnd && $endAt > $cursor;
                });
                if (!$taken) {
                    $slots[] = [
                        'date' => $day->toDateString(),
                        'start' => $cursor->format('H:i'),
                        'end' => $slotEnd->format('H:i'),
                    ];
                }
                $cursor->addMinutes(30);
            }
            $day->addDay();
        }

        return $slots;
    }

    protected function validated(Request $request, $id = null): array
    {
        $data = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'staff_id' => 'nullable|exists:users,id',
            'branch_id' => 'nullable|exists:appointment_branches,id',
            'client_group_id' => 'nullable|exists:client_groups,id',
            'title' => 'nullable|string|max:255',
            'starts_at' => 'required|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'status' => 'nullable|in:scheduled,completed,cancelled,no_show',
            'note' => 'nullable|string',
        ]);

        $data['status'] = $data['status'] ?? 'scheduled';
        if (empty($data['ends_at'])) {
            $data['ends_at'] = Carbon::parse($data['starts_at'])->addMinutes(30);
        }

        if (empty($data['title']) && !empty($data['user_id'])) {
            $data['title'] = optional(User::find($data['user_id']))->display_name;
        }

        if (empty($data['client_group_id']) && !empty($data['user_id'])) {
            $data['client_group_id'] = optional(User::find($data['user_id']))->client_group_id;
        }

        return $data;
    }
}
