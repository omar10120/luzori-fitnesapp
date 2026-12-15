<div class="card mb-3 border-0 shadow-sm">
    <div class="card-header bg-transparent">
        <h5 class="mb-0">{{ __('message.filters') }}</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('follow-up.index') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.contact_method') }}</label>
                    <select name="contact_method" class="form-control">
                        <option value="">{{ __('message.select_name', ['select' => __('message.contact_method')]) }}</option>
                        <option value="call" @selected(request('contact_method') === 'call')>{{ __('message.contact_call') }}</option>
                        <option value="whatsapp" @selected(request('contact_method') === 'whatsapp')>{{ __('message.contact_whatsapp') }}</option>
                        <option value="sms" @selected(request('contact_method') === 'sms')>{{ __('message.contact_sms') }}</option>
                        <option value="email" @selected(request('contact_method') === 'email')>{{ __('message.contact_email') }}</option>
                        <option value="other" @selected(request('contact_method') === 'other')>{{ __('message.contact_other') }}</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.status') }}</label>
                    <select name="status" class="form-control">
                        <option value="">{{ __('message.select_name', ['select' => __('message.status')]) }}</option>
                        <option value="waiting" @selected(request('status') === 'waiting')>{{ __('message.follow_up_waiting') }}</option>
                        <option value="contacted" @selected(request('status') === 'contacted')>{{ __('message.follow_up_contacted') }}</option>
                        <option value="done" @selected(request('status') === 'done')>{{ __('message.follow_up_done') }}</option>
                        <option value="cancelled" @selected(request('status') === 'cancelled')>{{ __('message.follow_up_cancelled') }}</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.client_groups') }}</label>
                    <select name="client_group_id" class="form-control">
                        <option value="">{{ __('message.select_name', ['select' => __('message.client_groups')]) }}</option>
                        @foreach($groups as $id => $name)
                            <option value="{{ $id }}" @selected((int) request('client_group_id') === (int) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.contact_date_from') }}</label>
                    <input type="date" name="contact_date_from" value="{{ request('contact_date_from') }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.contact_date_to') }}</label>
                    <input type="date" name="contact_date_to" value="{{ request('contact_date_to') }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.subscription_status') }}</label>
                    <select name="subscription_status" class="form-control">
                        <option value="">{{ __('message.select_name', ['select' => __('message.subscription_status')]) }}</option>
                        <option value="active" @selected(request('subscription_status') === 'active')>{{ __('message.has_subscription') }}</option>
                        <option value="none" @selected(request('subscription_status') === 'none')>{{ __('message.no_subscription') }}</option>
                    </select>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-3">
                <button type="submit" class="btn btn-dark text-warning btn-sm">{{ __('message.filter') }}</button>
                <a href="{{ route('follow-up.index') }}" class="btn btn-link btn-sm">{{ __('message.reset') }}</a>
            </div>
        </form>
    </div>
</div>
