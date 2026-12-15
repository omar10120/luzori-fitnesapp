<x-app-layout>
<style>
    .appt-empty-banner { background:#FFF9C4; color:#5D4037; border-radius:12px; padding:1.25rem 1.5rem; font-weight:600; }
    .appt-day-card { border:1px solid #eee; border-radius:12px; overflow:hidden; }
    .appt-day-card .appt-day-head { cursor:pointer; padding:.9rem 1rem; background:#fff; display:flex; justify-content:space-between; align-items:center; }
    .appt-day-card .appt-day-body { border-top:1px solid #f0f0f0; }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="fw-semibold text-dark">{{ $from }} - {{ $to }}</div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-link text-decoration-none text-dark px-2 appt-expand-all">{{ __('message.expand_all') }}</button>
        <button type="button" class="btn btn-dark text-warning btn-sm appt-collapse-all">{{ __('message.collapse_all') }}</button>
        <button type="button" class="btn btn-dark text-warning btn-sm" data-bs-toggle="collapse" data-bs-target="#apptFiltersPanel">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="me-1"><path d="M4 5h16l-6 7v5l-4 2v-7L4 5z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
            {{ __('message.filters') }}
        </button>
    </div>
</div>

<div class="collapse mb-3 {{ request()->hasAny(['from','to','staff_id','branch_id','q']) ? 'show' : '' }}" id="apptFiltersPanel">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.from') }}</label>
                    <input type="date" name="from" value="{{ $from }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.to') }}</label>
                    <input type="date" name="to" value="{{ $to }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.doctor') }}</label>
                    <select name="staff_id" class="form-control">
                        <option value="">{{ __('message.select_name', ['select' => __('message.doctor')]) }}</option>
                        @foreach($doctors as $id => $name)
                            <option value="{{ $id }}" @selected((int) request('staff_id') === (int) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.branch') }}</label>
                    <select name="branch_id" class="form-control">
                        <option value="">{{ __('message.select_name', ['select' => __('message.branch')]) }}</option>
                        @foreach($branches as $id => $name)
                            <option value="{{ $id }}" @selected((int) request('branch_id') === (int) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('message.search') }}</label>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('message.enter_client_code_or_phone') }}">
                </div>
                <div class="col-12 d-flex justify-content-end gap-2">
                    <a href="{{ route('appointment.next') }}" class="btn btn-link">{{ __('message.reset') }}</a>
                    <button type="submit" class="btn btn-dark text-warning">{{ __('message.filter') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($appointments->isEmpty())
    <div class="appt-empty-banner">{{ __('message.no_appointments_for_dates') }}</div>
@else
    <div class="d-flex flex-column gap-2" id="apptAccordion">
        @foreach($appointments as $day => $items)
            <div class="appt-day-card">
                <div class="appt-day-head" data-bs-toggle="collapse" data-bs-target="#day-{{ md5($day) }}">
                    <strong>{{ $day }}</strong>
                    <span class="badge bg-dark text-warning">{{ $items->count() }}</span>
                </div>
                <div id="day-{{ md5($day) }}" class="collapse show appt-day-body">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('message.user') }}</th>
                                    <th>{{ __('message.doctor') }}</th>
                                    <th>{{ __('message.branch') }}</th>
                                    <th>{{ __('message.time') }}</th>
                                    <th>{{ __('message.status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $row)
                                    <tr>
                                        <td>{{ optional($row->client)->display_name ?: ($row->title ?: '—') }}</td>
                                        <td>{{ optional($row->staff)->display_name ?: '—' }}</td>
                                        <td>{{ optional($row->branch)->name ?: '—' }}</td>
                                        <td>{{ optional($row->starts_at)->format('h:i a') }}</td>
                                        <td>{{ __('message.appt_'.$row->status) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif

@include('appointment.partials.expand_scripts')
</x-app-layout>
