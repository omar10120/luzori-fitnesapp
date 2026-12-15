<x-app-layout>
<style>
    .appt-stat-card { border:1px solid #eee; border-radius:14px; background:#fff; padding:1rem 1.1rem; height:100%; }
    .appt-stat-icon { width:42px; height:42px; border-radius:10px; background:#111; display:inline-flex; align-items:center; justify-content:center; }
    .appt-stat-icon svg path { stroke:#FACC15; }
    .appt-empty { color:#9CA3AF; text-align:center; padding:3rem 1rem; }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="fw-semibold text-dark">{{ $from }} - {{ $to }}</div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-dark btn-sm appt-expand-all">{{ __('message.expand_all') }}</button>
        <button type="button" class="btn btn-dark btn-sm appt-collapse-all">{{ __('message.collapse_all') }}</button>
        <button type="button" class="btn btn-dark text-warning btn-sm" data-bs-toggle="collapse" data-bs-target="#apptFiltersPanel">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="me-1"><path d="M4 5h16l-6 7v5l-4 2v-7L4 5z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
            {{ __('message.filters') }}
        </button>
    </div>
</div>

<div class="collapse mb-3 {{ request()->hasAny(['from','to','staff_id','branch_id','status']) ? 'show' : '' }}" id="apptFiltersPanel">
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
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.status') }}</label>
                    <select name="status" class="form-control">
                        <option value="">{{ __('message.select_name', ['select' => __('message.status')]) }}</option>
                        <option value="scheduled" @selected(request('status') === 'scheduled')>{{ __('message.appt_scheduled') }}</option>
                        <option value="completed" @selected(request('status') === 'completed')>{{ __('message.appt_completed') }}</option>
                        <option value="cancelled" @selected(request('status') === 'cancelled')>{{ __('message.appt_cancelled') }}</option>
                        <option value="no_show" @selected(request('status') === 'no_show')>{{ __('message.appt_no_show') }}</option>
                    </select>
                </div>
                <div class="col-12 d-flex justify-content-end gap-2">
                    <a href="{{ route('appointment.report') }}" class="btn btn-link">{{ __('message.reset') }}</a>
                    <button type="submit" class="btn btn-dark text-warning">{{ __('message.filter') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@php
    $statIcon = '<span class="appt-stat-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M5 7h14M5 12h14M5 17h10" stroke-width="2" stroke-linecap="round"/></svg></span>';
@endphp
<div class="row g-3 mb-3">
    <div class="col-md-3 col-6">
        <div class="appt-stat-card d-flex align-items-center gap-3">
            {!! $statIcon !!}
            <div>
                <div class="text-muted small">{{ __('message.stat_today') }}</div>
                <div class="fs-4 fw-bold">{{ $stats['today'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="appt-stat-card d-flex align-items-center gap-3">
            {!! $statIcon !!}
            <div>
                <div class="text-muted small">{{ __('message.stat_weekly') }}</div>
                <div class="fs-4 fw-bold">{{ $stats['weekly'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="appt-stat-card d-flex align-items-center gap-3">
            {!! $statIcon !!}
            <div>
                <div class="text-muted small">{{ __('message.stat_monthly') }}</div>
                <div class="fs-4 fw-bold">{{ $stats['monthly'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="appt-stat-card d-flex align-items-center gap-3">
            {!! $statIcon !!}
            <div>
                <div class="text-muted small">{{ __('message.stat_period') }}</div>
                <div class="fs-4 fw-bold">{{ $stats['period'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-start">
        <div>
            <h5 class="mb-0">{{ __('message.appointments') }}</h5>
            <small class="text-muted">{{ __('message.last_7_days_rate') }}</small>
        </div>
        <div class="fs-3 fw-bold">{{ $last7Count }}</div>
    </div>
    <div class="card-body">
        @if($last7->isEmpty())
            <div class="appt-empty">{{ __('message.no_data_yet') }}</div>
        @else
            <div class="d-flex flex-column gap-2" id="apptAccordion">
                @foreach($last7 as $day => $items)
                    <div class="border rounded-3 overflow-hidden">
                        <div class="px-3 py-2 d-flex justify-content-between align-items-center bg-light" data-bs-toggle="collapse" data-bs-target="#rep-{{ md5($day) }}" style="cursor:pointer">
                            <strong>{{ $day }}</strong>
                            <span class="badge bg-dark text-warning">{{ $items->count() }}</span>
                        </div>
                        <div id="rep-{{ md5($day) }}" class="collapse show">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>{{ __('message.user') }}</th>
                                            <th>{{ __('message.doctor') }}</th>
                                            <th>{{ __('message.time') }}</th>
                                            <th>{{ __('message.status') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($items as $row)
                                            <tr>
                                                <td>{{ optional($row->client)->display_name ?: ($row->title ?: '—') }}</td>
                                                <td>{{ optional($row->staff)->display_name ?: '—' }}</td>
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
    </div>
</div>

@include('appointment.partials.expand_scripts')
</x-app-layout>
