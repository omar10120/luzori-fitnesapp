<div class="card mb-3 border-0 shadow-sm">
    <div class="card-header bg-transparent">
        <h5 class="mb-0">{{ __('message.filters') }}</h5>
    </div>
    <div class="card-body">
        <form id="client-reminder-filters" method="GET" action="{{ route('client-reminder.index') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.date') }}</label>
                    <input type="date" name="reminder_date" value="{{ request('reminder_date', now()->toDateString()) }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.assign_to') }}</label>
                    <select name="assigned_to" class="form-control">
                        <option value="">{{ __('message.select_name', ['select' => __('message.assign_to')]) }}</option>
                        @foreach($staff as $id => $name)
                            <option value="{{ $id }}" @selected((int) request('assigned_to') === (int) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.status') }}</label>
                    <select name="status" class="form-control">
                        <option value="">{{ __('message.select_name', ['select' => __('message.status')]) }}</option>
                        <option value="pending" @selected(request('status') === 'pending')>{{ __('message.reminder_pending') }}</option>
                        <option value="done" @selected(request('status') === 'done')>{{ __('message.reminder_done') }}</option>
                        <option value="cancelled" @selected(request('status') === 'cancelled')>{{ __('message.reminder_cancelled') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.special_lists') }}</label>
                    <select name="special_list" class="form-control">
                        <option value="">{{ __('message.select_name', ['select' => __('message.special_lists')]) }}</option>
                        @foreach($specialLists as $list)
                            <option value="{{ $list }}" @selected(request('special_list') === $list)>{{ $list }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.upcoming_past') }}</label>
                    <select name="date_range" class="form-control">
                        <option value="all" @selected(request('date_range') === 'all')>{{ __('message.all') }}</option>
                        <option value="upcoming" @selected(request('date_range', 'upcoming') === 'upcoming')>{{ __('message.upcoming') }}</option>
                        <option value="past" @selected(request('date_range') === 'past')>{{ __('message.past') }}</option>
                    </select>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-3">
                <button type="submit" class="btn btn-dark btn-sm">{{ __('message.save_filter') }}</button>
                <button type="submit" class="btn btn-dark btn-sm">{{ __('message.filter') }}</button>
                <a href="{{ route('client-reminder.index') }}" class="btn btn-link btn-sm">{{ __('message.reset') }}</a>
            </div>
        </form>
    </div>
</div>
