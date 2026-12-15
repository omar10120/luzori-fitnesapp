<div class="card mb-3 border-0 shadow-sm">
    <div class="card-header bg-transparent">
        <h5 class="mb-0">{{ __('message.filters') }}</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('client-app-request.index') }}">
            <input type="hidden" name="request_type" value="{{ $type }}">
            <div class="row g-3">
                @if($type === 'diet')
                    <div class="col-md-4">
                        <label class="form-label">{{ __('message.user') }}</label>
                        <select name="user_id" class="form-control">
                            <option value="">{{ __('message.select_name', ['select' => __('message.user')]) }}</option>
                            @foreach($clients as $id => $name)
                                <option value="{{ $id }}" @selected((int) request('user_id') === (int) $id)>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('message.status') }}</label>
                        <select name="status" class="form-control">
                            <option value="">{{ __('message.select_name', ['select' => __('message.status')]) }}</option>
                            <option value="pending" @selected(request('status') === 'pending')>{{ __('message.reminder_pending') }}</option>
                            <option value="approved" @selected(request('status') === 'approved')>{{ __('message.approved') }}</option>
                            <option value="rejected" @selected(request('status') === 'rejected')>{{ __('message.rejected') }}</option>
                            <option value="done" @selected(request('status') === 'done')>{{ __('message.reminder_done') }}</option>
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
                        <label class="form-label">{{ __('message.from') }}</label>
                        <input type="date" name="from" value="{{ request('from') }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('message.to') }}</label>
                        <input type="date" name="to" value="{{ request('to') }}" class="form-control">
                    </div>
                @else
                    <div class="col-md-3">
                        <label class="form-label">{{ __('message.search') }}</label>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('message.search') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('message.status') }}</label>
                        <select name="status" class="form-control">
                            <option value="">{{ __('message.select_name', ['select' => __('message.status')]) }}</option>
                            <option value="pending" @selected(request('status') === 'pending')>{{ __('message.reminder_pending') }}</option>
                            <option value="approved" @selected(request('status') === 'approved')>{{ __('message.approved') }}</option>
                            <option value="rejected" @selected(request('status') === 'rejected')>{{ __('message.rejected') }}</option>
                            <option value="done" @selected(request('status') === 'done')>{{ __('message.reminder_done') }}</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('message.from') }}</label>
                        <input type="date" name="from" value="{{ request('from') }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('message.to') }}</label>
                        <input type="date" name="to" value="{{ request('to') }}" class="form-control">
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
                @endif
            </div>
            <div class="d-flex justify-content-end gap-2 mt-3">
                <button type="submit" class="btn btn-dark text-warning">{{ __('message.filter') }}</button>
                <a href="{{ route('client-app-request.index', ['request_type' => $type]) }}" class="btn btn-link">{{ __('message.reset') }}</a>
            </div>
        </form>
    </div>
</div>
