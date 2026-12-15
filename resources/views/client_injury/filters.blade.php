<div class="card mb-3 border-0 shadow-sm">
    <div class="card-header bg-transparent">
        <h5 class="mb-0">{{ __('message.filters') }}</h5>
    </div>
    <div class="card-body">
        <form id="client-injury-filters" method="GET" action="{{ route('client-injury.index') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.reassessment_date') }}</label>
                    <input type="date" name="reassessment_date" value="{{ request('reassessment_date') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.reassessment_status') }}</label>
                    <select name="reassessment_status" class="form-control">
                        <option value="">{{ __('message.select_reassessment_status') }}</option>
                        <option value="pending" @selected(request('reassessment_status') === 'pending')>{{ __('message.reassessment_pending') }}</option>
                        <option value="done" @selected(request('reassessment_status') === 'done')>{{ __('message.reassessment_done') }}</option>
                        <option value="overdue" @selected(request('reassessment_status') === 'overdue')>{{ __('message.reassessment_overdue') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.client_groups') }}</label>
                    <select name="client_group" class="form-control">
                        <option value="">{{ __('message.select_client_groups') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.subscription_status') }}</label>
                    <select name="subscription_status" class="form-control">
                        <option value="">{{ __('message.select_subscription_status') }}</option>
                        <option value="subscribed" @selected(request('subscription_status') === 'subscribed')>{{ __('message.subscribed') }}</option>
                        <option value="not_subscribed" @selected(request('subscription_status') === 'not_subscribed')>{{ __('message.not_subscribed') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.renew_status') }}</label>
                    <select name="renew_status" class="form-control">
                        <option value="">{{ __('message.select_renew_status') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.from') }}</label>
                    <input type="date" name="from" value="{{ request('from') }}" class="form-control" placeholder="{{ __('message.enter_from') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.to') }}</label>
                    <input type="date" name="to" value="{{ request('to') }}" class="form-control" placeholder="{{ __('message.enter_to') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.client_diseases') }}</label>
                    <select name="injure_id" class="form-control">
                        <option value="">{{ __('message.select_injures') }}</option>
                        @foreach($injures as $injure)
                            <option value="{{ $injure->id }}" @selected((int) request('injure_id') === (int) $injure->id)>{{ $injure->display_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-3">
                <button type="submit" name="save_filter" value="1" class="btn btn-dark btn-sm">{{ __('message.save_filter') }}</button>
                <button type="submit" class="btn btn-dark btn-sm">{{ __('message.filter') }}</button>
                <a href="{{ route('client-injury.index') }}" class="btn btn-dark btn-sm">{{ __('message.reset') }}</a>
                <a href="{{ route('client-injury.export', request()->query()) }}" class="btn btn-dark btn-sm">{{ __('message.export') }}</a>
            </div>
        </form>
    </div>
</div>
