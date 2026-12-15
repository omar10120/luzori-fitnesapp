<?php

namespace App\Mail;

use App\Models\AppSetting;
use App\Models\PlanEndRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PlanEndMail extends Mailable
{
    use Queueable, SerializesModels;

    public PlanEndRequest $planEnd;
    public string $planLabel;

    public function __construct(PlanEndRequest $planEnd, string $planLabel)
    {
        $this->planEnd = $planEnd;
        $this->planLabel = $planLabel;
    }

    public function build()
    {
        $app = AppSetting::first();
        $subject = __('message.plan_end_email_subject', ['plan' => $this->planLabel]);

        return $this->subject($subject)
            ->view('emails.plan_end', [
                'planEnd' => $this->planEnd,
                'planLabel' => $this->planLabel,
                'appName' => $app->site_name ?? config('app.name'),
                'checkInName' => optional($this->planEnd->checkIn)->name,
            ]);
    }
}
