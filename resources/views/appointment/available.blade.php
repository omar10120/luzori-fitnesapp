<x-app-layout>
<style>
    .appt-empty { color:#9CA3AF; text-align:center; padding:3rem 1rem; font-weight:500; }
    .doctor-row-head { cursor:pointer; }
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

<div class="collapse mb-3 {{ request()->hasAny(['from','to','staff_id','branch_id']) ? 'show' : '' }}" id="apptFiltersPanel">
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
                    <label class="form-label">{{ __('message.branch') }}</label>
                    <select name="branch_id" class="form-control">
                        <option value="">{{ __('message.select_name', ['select' => __('message.branch')]) }}</option>
                        @foreach($branches as $id => $name)
                            <option value="{{ $id }}" @selected((int) $branchId === (int) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.doctor') }}</label>
                    <select name="staff_id" class="form-control">
                        <option value="">{{ __('message.select_name', ['select' => __('message.doctor')]) }}</option>
                        @foreach($doctorOptions as $id => $name)
                            <option value="{{ $id }}" @selected((int) $staffId === (int) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 d-flex justify-content-end gap-2">
                    <a href="{{ route('appointment.available') }}" class="btn btn-link">{{ __('message.reset') }}</a>
                    <button type="submit" class="btn btn-dark text-warning">{{ __('message.filter') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr>
                        <th class="ps-3">{{ __('message.doctor_name') }}</th>
                        <th class="text-end pe-3">{{ __('message.details') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($doctorRows as $row)
                        <tr class="doctor-row-head" data-bs-toggle="collapse" data-bs-target="#doc-{{ $row['id'] }}">
                            <td class="ps-3 fw-semibold">{{ $row['name'] }}</td>
                            <td class="text-end pe-3">
                                <span class="badge bg-dark text-warning">{{ $row['count'] }} {{ __('message.slots') }}</span>
                            </td>
                        </tr>
                        <tr class="border-0">
                            <td colspan="2" class="p-0 border-0">
                                <div id="doc-{{ $row['id'] }}" class="collapse show">
                                    <div class="px-3 pb-3">
                                        <div class="row g-2">
                                            @foreach($row['slots'] as $slot)
                                                <div class="col-6 col-md-3 col-lg-2">
                                                    <div class="border rounded-3 p-2 text-center small">
                                                        <div class="text-muted">{{ $slot['date'] }}</div>
                                                        <div>{{ $slot['start'] }} - {{ $slot['end'] }}</div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="appt-empty">{{ __('message.no_data_found') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('appointment.partials.expand_scripts')
</x-app-layout>
