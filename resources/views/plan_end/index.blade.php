<x-app-layout>
<div class="mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <h4 class="mb-0">{{ $pageTitle }}</h4>
    <div class="btn-group">
        <a href="{{ route('plan-end.upcoming') }}" class="btn btn-sm {{ $status === 'upcoming' ? 'btn-dark text-warning' : 'btn-outline-secondary' }}">{{ __('message.upcoming') }}</a>
        <a href="{{ route('plan-end.submitted') }}" class="btn btn-sm {{ $status === 'submitted' ? 'btn-dark text-warning' : 'btn-outline-secondary' }}">{{ __('message.submitted') }}</a>
        <a href="{{ route('plan-end.settings') }}" class="btn btn-sm btn-outline-secondary">{{ __('message.settings') }}</a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">{{ __('message.search') }}</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('message.search_here') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('message.type') }}</label>
                <select name="plan_type" class="form-control">
                    <option value="">{{ __('message.all') }}</option>
                    <option value="diet" @selected(request('plan_type') === 'diet')>{{ __('message.diet_plan') }}</option>
                    <option value="workout" @selected(request('plan_type') === 'workout')>{{ __('message.workout_plan') }}</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-dark text-warning" type="submit">{{ __('message.filter') }}</button>
                <a href="{{ route($status === 'submitted' ? 'plan-end.submitted' : 'plan-end.upcoming') }}" class="btn btn-link">{{ __('message.reset') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        @if($rows->isEmpty())
            <div class="text-center py-5">
                <div class="display-6 fw-bold">{{ __('message.oops') }}</div>
                <div class="text-muted">{{ __('message.we_cant_find_any_data') }}</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('message.client') }}</th>
                            <th>{{ __('message.type') }}</th>
                            <th>{{ __('message.plan') }}</th>
                            <th>{{ __('message.end_date') }}</th>
                            <th>{{ __('message.check_in') }}</th>
                            <th>{{ __('message.status') }}</th>
                            <th>{{ __('message.notified_at') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $i => $row)
                            <tr>
                                <td>{{ $rows->firstItem() + $i }}</td>
                                <td>
                                    <a href="{{ route('users.show', $row->user_id) }}">{{ optional($row->client)->display_name ?: '—' }}</a>
                                </td>
                                <td>
                                    <span class="badge {{ $row->plan_type === 'diet' ? 'bg-success' : 'bg-primary' }}">
                                        {{ $row->plan_type === 'diet' ? __('message.diet_plan') : __('message.workout_plan') }}
                                    </span>
                                </td>
                                <td>{{ $row->plan_title }}</td>
                                <td>{{ optional($row->ends_at)->format('Y-m-d') ?: '—' }}</td>
                                <td>{{ optional($row->checkIn)->name ?: '—' }}</td>
                                <td>{{ __('message.plan_end_'.$row->status) }}</td>
                                <td>{{ optional($row->notified_at)->format('Y-m-d H:i') ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $rows->links() }}
        @endif
    </div>
</div>
</x-app-layout>
