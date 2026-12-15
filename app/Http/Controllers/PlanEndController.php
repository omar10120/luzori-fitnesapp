<?php

namespace App\Http\Controllers;

use App\Helpers\AuthHelper;
use App\Models\CheckIn;
use App\Models\PlanEndRequest;
use App\Models\Setting;
use Illuminate\Http\Request;

class PlanEndController extends Controller
{
    public function upcoming(Request $request)
    {
        return $this->list('upcoming', $request);
    }

    public function submitted(Request $request)
    {
        return $this->list('submitted', $request);
    }

    public function settings()
    {
        $this->authorizeList();
        $pageTitle = __('message.plan_end_settings');
        $checkIns = CheckIn::active()->orderBy('name')->pluck('name', 'id');
        $dietFormId = Setting::where('key', 'diet_end_check_in_id')->value('value');
        $workoutFormId = Setting::where('key', 'workout_end_check_in_id')->value('value');

        return view('plan_end.settings', compact(
            'pageTitle',
            'checkIns',
            'dietFormId',
            'workoutFormId'
        ));
    }

    public function updateSettings(Request $request)
    {
        $this->authorizeList();
        $data = $request->validate([
            'diet_end_check_in_id' => 'nullable|exists:check_ins,id',
            'workout_end_check_in_id' => 'nullable|exists:check_ins,id',
        ]);

        Setting::updateOrCreate(
            ['key' => 'diet_end_check_in_id'],
            ['type' => 'plan_end', 'key' => 'diet_end_check_in_id', 'value' => $data['diet_end_check_in_id'] ?? null]
        );
        Setting::updateOrCreate(
            ['key' => 'workout_end_check_in_id'],
            ['type' => 'plan_end', 'key' => 'workout_end_check_in_id', 'value' => $data['workout_end_check_in_id'] ?? null]
        );

        return redirect()->route('plan-end.settings')
            ->withSuccess(__('message.updated'));
    }

    protected function list(string $status, Request $request)
    {
        $this->authorizeList();
        $pageTitle = $status === 'submitted'
            ? __('message.plan_end_submitted_title')
            : __('message.plan_end_upcoming_title');

        $rows = PlanEndRequest::with(['client', 'checkIn', 'diet', 'workout', 'schedule'])
            ->where('status', $status)
            ->when($request->filled('plan_type'), fn ($q) => $q->where('plan_type', $request->plan_type))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = $request->q;
                $q->whereHas('client', function ($c) use ($term) {
                    $c->where('display_name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('id', $term);
                });
            })
            ->latest('ends_at')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('plan_end.index', compact('pageTitle', 'rows', 'status'));
    }

    protected function authorizeList(): void
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            abort(403, __('message.permission_denied_for_account'));
        }
    }
}
