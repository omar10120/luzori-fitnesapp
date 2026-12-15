<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('message.plan_end_email_subject', ['plan' => $planLabel]) }}</title>
</head>
<body style="font-family: Arial, sans-serif; color:#222; line-height:1.5;">
    <p>{{ __('message.hello') }} {{ optional($planEnd->client)->display_name }},</p>
    <p>{{ __('message.plan_end_email_body', ['plan' => $planLabel, 'app' => $appName]) }}</p>
    @if(!empty($checkInName))
        <p><strong>{{ __('message.check_in') }}:</strong> {{ $checkInName }}</p>
    @endif
    <p>{{ __('message.plan_end_email_footer') }}</p>
    <p>{{ $appName }}</p>
</body>
</html>
