@php
    $sub = $activeSubscription ?? null;
    $subLabel = $sub
        ? (data_get($sub->package_data, 'name') ?: optional($activePackage)->name ?: __('message.subscription'))
        : __('message.no_subscription');
    $email = $data->email ?? '';
    $username = $data->username ?? '';
    $phone = $data->phone_number ?? '';
    $credLines = array_filter([
        $email ? 'Email: '.$email : null,
        $username ? 'Username: '.$username : null,
        $phone ? 'Phone: '.$phone : null,
    ]);
    $credentialsBase = implode("\n", $credLines);
    $iosUrl = SettingData('APPVERSION', 'APPVERSION_APPSTORE_URL') ?: '';
    $androidUrl = SettingData('APPVERSION', 'APPVERSION_PLAYSTORE_URL') ?: '';
    $portalUrl = rtrim(config('app.frontend_url') ?: config('app.url'), '/');
    $mobileCopy = trim(
        ($iosUrl ? "iOS: {$iosUrl}\n" : '').
        ($androidUrl ? "Android: {$androidUrl}\n" : '').
        $credentialsBase
    );
    $portalCopy = trim(($portalUrl ? "Portal: {$portalUrl}\n" : '').$credentialsBase);
    $latestNote = ($clientNotes ?? collect())->first();
    $inFollowUp = (bool) optional($data->followUp)->id;
@endphp
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <div class="d-flex flex-wrap gap-3 align-items-start">
            <div class="position-relative flex-shrink-0">
                <img src="{{ getSingleMedia($data, 'profile_image') }}" class="rounded-4" style="width:96px;height:96px;object-fit:cover" alt="">
                <span class="position-absolute top-0 start-0 translate-middle p-1 bg-success border border-light rounded-circle"></span>
            </div>
            <div class="flex-grow-1">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <h4 class="mb-0">{{ $data->display_name }}</h4>
                    <span class="badge bg-dark text-warning">{{ $subLabel }}</span>
                    @if($data->is_blacklisted)
                        <span class="badge bg-danger">{{ __('message.blacklisted') }}</span>
                    @endif
                    <span class="badge bg-secondary">{{ $data->is_verified ? __('message.verified') : __('message.unverified') }}</span>
                    <a href="{{ route('users.edit', $data->id) }}" class="btn btn-sm btn-light ms-auto">{{ __('message.edit') }}</a>
                </div>
                <div class="d-flex flex-wrap gap-3 text-muted small mb-3">
                    <span>#{{ $data->id }}</span>
                    <span>{{ optional($data->clientGroup)->name ?: '—' }}</span>
                    <span>{{ $data->phone_number ?: 'N/A' }}</span>
                </div>
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#copyCredentialsModal">{{ __('message.copy_credentials') }}</button>
                    <a href="{{ route('client-reminder.create', ['user_id' => $data->id]) }}" class="btn btn-sm btn-outline-secondary">+ {{ __('message.add_reminder') }}</a>
                    <a href="{{ route('users.show', [$data->id, 'check-ins']) }}" class="btn btn-sm btn-outline-secondary">? {{ __('message.check_ins') }}</a>
                    <form method="POST" action="{{ route('follow-up.send', $data->id) }}" class="d-inline">@csrf
                        <button class="btn btn-sm btn-outline-secondary" type="submit">
                            {{ $inFollowUp ? __('message.undo_from_follow_up') : __('message.send_to_follow_up') }}
                        </button>
                    </form>
                    <a href="javascript:void(0)" class="btn btn-sm btn-outline-secondary open-client-calls" data-user-id="{{ $data->id }}">{{ __('message.client_calls') }}</a>
                    <a href="javascript:void(0)" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#clientCallModal" data-user-id="{{ $data->id }}">+ {{ __('message.add_call') }}</a>
                    <form method="POST" action="{{ route('users.toggle-blacklist', $data->id) }}" class="d-inline">@csrf
                        <button class="btn btn-sm {{ $data->is_blacklisted ? 'btn-secondary' : 'btn-danger' }}" type="submit">
                            {{ $data->is_blacklisted ? __('message.remove_from_blacklist') : __('message.add_to_blacklist') }}
                        </button>
                    </form>
                </div>
                <div class="border border-dashed rounded-3 px-3 py-2 text-muted small d-inline-block">{{ __('message.no_tags') }}</div>
            </div>
        </div>
    </div>
</div>

@if($latestNote)
    <div class="alert mb-3" style="background:#FFF8DB;border:1px solid #F6E7A1;">
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-1">
            <strong>{{ __('message.note_by') }}: {{ optional($latestNote->agent)->display_name ?: '—' }}</strong>
            <span>
                {{ __('message.note_status') }}:
                <span class="badge" style="background:#7C3AED">{{ $latestNote->status ?: 'waiting' }}</span>
            </span>
        </div>
        <div class="small text-muted mb-1">
            {{ optional($latestNote->contact_date ?: $latestNote->created_at)->diffForHumans() }}
            - {{ optional($latestNote->contact_date ?: $latestNote->created_at)->format('Y-m-d h:ia') }}
        </div>
        <div>{{ $latestNote->note }}</div>
    </div>
@endif

<div class="modal fade" id="copyCredentialsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-semibold">{{ __('message.copy_credentials') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-2">
                <div class="d-flex flex-column gap-3">
                    <label class="border rounded-3 p-3 d-flex gap-3 align-items-start mb-0" style="cursor:pointer">
                        <input type="radio" name="copy_credentials_type" value="mobile" class="mt-1" checked
                               data-copy="{{ e($mobileCopy) }}">
                        <span>
                            <span class="fw-semibold d-block">{{ __('message.mobile_app') }}</span>
                            <span class="text-muted small">{{ __('message.copy_mobile_app_hint') }}</span>
                        </span>
                    </label>
                    <label class="border rounded-3 p-3 d-flex gap-3 align-items-start mb-0" style="cursor:pointer">
                        <input type="radio" name="copy_credentials_type" value="portal" class="mt-1"
                               data-copy="{{ e($portalCopy) }}">
                        <span>
                            <span class="fw-semibold d-block">{{ __('message.web_portal') }}</span>
                            <span class="text-muted small">{{ __('message.copy_web_portal_hint') }}</span>
                        </span>
                    </label>
                </div>
                <button type="button" class="btn btn-dark text-warning w-100 mt-4" id="copyCredentialsBtn">{{ __('message.copy') }}</button>
            </div>
        </div>
    </div>
</div>
