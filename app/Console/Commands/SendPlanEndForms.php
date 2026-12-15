<?php

namespace App\Console\Commands;

use App\Mail\PlanEndMail;
use App\Models\CheckIn;
use App\Models\ClientCheckInSchedule;
use App\Models\Diet;
use App\Models\PlanEndRequest;
use App\Models\Setting;
use App\Models\User;
use App\Models\Workout;
use App\Notifications\CommonNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendPlanEndForms extends Command
{
    protected $signature = 'plan-end:send';

    protected $description = 'Send forms/notifications when diet or workout plans end';

    public function handle(): int
    {
        $dietCheckInId = (int) (Setting::where('key', 'diet_end_check_in_id')->value('value') ?: 0);
        $workoutCheckInId = (int) (Setting::where('key', 'workout_end_check_in_id')->value('value') ?: 0);

        $today = Carbon::today();
        $created = 0;

        Diet::query()
            ->whereNotNull('user_id')
            ->where('user_id', '>', 0)
            ->whereNotNull('total_time')
            ->where('total_time', '>', 0)
            ->whereRaw('DATE(DATE_ADD(created_at, INTERVAL total_time DAY)) <= ?', [$today->toDateString()])
            ->orderBy('id')
            ->chunkById(100, function ($diets) use ($dietCheckInId, &$created) {
                foreach ($diets as $diet) {
                    if ($this->processPlan('diet', $diet, $dietCheckInId)) {
                        $created++;
                    }
                }
            });

        Workout::query()
            ->whereNotNull('user_id')
            ->where('user_id', '>', 0)
            ->withCount('workoutDay')
            ->orderBy('id')
            ->chunkById(100, function ($workouts) use ($workoutCheckInId, $today, &$created) {
                foreach ($workouts as $workout) {
                    $days = (int) ($workout->duration_days ?: $workout->workout_day_count ?: 0);
                    if ($days <= 0 || !$workout->created_at) {
                        continue;
                    }
                    $endsAt = $workout->created_at->copy()->addDays($days)->startOfDay();
                    if ($endsAt->gt($today)) {
                        continue;
                    }
                    if ($this->processPlan('workout', $workout, $workoutCheckInId, $endsAt)) {
                        $created++;
                    }
                }
            });

        $this->info("Processed plan end notifications. New: {$created}");

        return self::SUCCESS;
    }

    protected function processPlan(string $type, $plan, int $checkInId, ?Carbon $endsAt = null): bool
    {
        $userId = (int) $plan->user_id;
        if ($userId <= 0) {
            return false;
        }

        $exists = PlanEndRequest::where('plan_type', $type)
            ->where('plan_id', $plan->id)
            ->where('user_id', $userId)
            ->exists();
        if ($exists) {
            return false;
        }

        if (!$endsAt) {
            $endsAt = method_exists($plan, 'getEndsAtAttribute') || isset($plan->ends_at)
                ? ($plan->ends_at ? Carbon::parse($plan->ends_at) : null)
                : null;
        }
        if (!$endsAt) {
            return false;
        }

        $checkIn = $checkInId > 0 ? CheckIn::find($checkInId) : null;
        $scheduleId = null;

        if ($checkIn) {
            $schedule = ClientCheckInSchedule::create([
                'user_id' => $userId,
                'check_in_id' => $checkIn->id,
                'assigned_by' => null,
                'status' => 'upcoming',
                'due_at' => now(),
                'next_check_in_at' => now()->addDays(max(1, (int) $checkIn->request_every_days)),
                'send_at' => now(),
                'note' => __('message.plan_end_auto_note', ['plan' => $type]),
            ]);
            $scheduleId = $schedule->id;
        }

        $row = PlanEndRequest::create([
            'user_id' => $userId,
            'plan_type' => $type,
            'plan_id' => $plan->id,
            'check_in_id' => $checkIn?->id,
            'schedule_id' => $scheduleId,
            'status' => 'upcoming',
            'ends_at' => $endsAt->toDateString(),
            'notified_at' => now(),
        ]);

        $client = User::find($userId);
        if (!$client) {
            return true;
        }

        $planLabel = $type === 'diet'
            ? __('message.diet_plan').': '.($plan->title ?? '#'.$plan->id)
            : __('message.workout_plan').': '.($plan->title ?? '#'.$plan->id);

        $this->notifyApp($client, $row, $planLabel);
        $this->notifyEmail($client, $row, $planLabel);

        return true;
    }

    protected function notifyApp(User $client, PlanEndRequest $row, string $planLabel): void
    {
        try {
            $client->notify(new CommonNotification('plan_end', [
                'subject' => __('message.plan_end_push_subject'),
                'message' => __('message.plan_end_push_body', ['plan' => $planLabel]),
                'type' => 'plan_end',
                'id' => $row->id,
                'posting_id' => $row->check_in_id,
                'image' => null,
            ]));
        } catch (\Throwable $e) {
            Log::warning('plan-end app notify failed: '.$e->getMessage());
        }
    }

    protected function notifyEmail(User $client, PlanEndRequest $row, string $planLabel): void
    {
        if (!$client->email) {
            return;
        }

        try {
            $row->loadMissing('checkIn', 'client');
            Mail::to($client->email)->send(new PlanEndMail($row, $planLabel));
            $row->email_sent_at = now();
            $row->save();
        } catch (\Throwable $e) {
            Log::warning('plan-end email failed: '.$e->getMessage());
        }
    }
}
