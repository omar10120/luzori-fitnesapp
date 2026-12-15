<x-app-layout>
@include('client_check_in.partials.tabs', ['tab' => $tab])

<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h4 class="mb-0">{{ $pageTitle }}</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">{{ __('message.dashboard') }}</li>
                <li class="breadcrumb-item active">{{ $pageTitle }}</li>
            </ol>
        </nav>
    </div>
    <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
        <div class="input-group" style="min-width:260px">
            <span class="input-group-text bg-white"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="#14B8A6" stroke-width="1.8"/><path d="M20 20l-3-3" stroke="#14B8A6" stroke-width="1.8" stroke-linecap="round"/></svg></span>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('message.search_here') }}">
        </div>
        <button type="button" class="btn btn-outline-info" data-bs-toggle="collapse" data-bs-target="#cciFilters">{{ __('message.filters') }}</button>
        <button type="submit" class="btn btn-info text-white">{{ __('message.saved_filters') }}</button>
    </form>
</div>

<div class="collapse mb-3 {{ request()->hasAny(['client_group_id','check_in_id']) ? 'show' : '' }}" id="cciFilters">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-end">
                <input type="hidden" name="q" value="{{ request('q') }}">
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
                    <label class="form-label">{{ __('message.check_ins') }}</label>
                    <select name="check_in_id" class="form-control">
                        <option value="">{{ __('message.select_check_ins') }}</option>
                        @foreach($checkIns as $id => $name)
                            <option value="{{ $id }}" @selected((int) request('check_in_id') === (int) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button class="btn btn-dark text-warning" type="submit">{{ __('message.filter') }}</button>
                    <a href="{{ route('client-check-in.client', ['tab' => $tab]) }}" class="btn btn-link">{{ __('message.reset') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        @if($rows->isEmpty())
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th><input type="checkbox" disabled></th>
                            <th>#</th>
                            @if($tab === 'submitted')
                                <th>{{ __('message.user') }}</th>
                                <th>{{ __('message.client_mobile') }}</th>
                                <th>{{ __('message.group') }}</th>
                                <th>{{ __('message.subscription') }}</th>
                                <th>{{ __('message.check_in') }}</th>
                                <th>{{ __('message.next_check_in') }}</th>
                                <th>{{ __('message.related_programs') }}</th>
                                <th>{{ __('message.submitted_at') }}</th>
                                <th>{{ __('message.note') }}</th>
                                <th>{{ __('message.label') }}</th>
                                <th>{{ __('message.action') }}</th>
                            @elseif($tab === 'upcoming')
                                <th>{{ __('message.check_in') }}</th>
                                <th>{{ __('message.next_check_in') }}</th>
                                <th>{{ __('message.user') }}</th>
                                <th>{{ __('message.client_phone') }}</th>
                                <th>{{ __('message.injures') }}</th>
                                <th>{{ __('message.subscription') }}</th>
                                <th>{{ __('message.group') }}</th>
                                <th>{{ __('message.remaining_days') }}</th>
                                <th>{{ __('message.team_note') }}</th>
                                <th>{{ __('message.actions') }}</th>
                            @else
                                <th>{{ __('message.check_in') }}</th>
                                <th>{{ __('message.user') }}</th>
                                <th>{{ __('message.by') }}</th>
                                <th>{{ __('message.client_phone') }}</th>
                                <th>{{ __('message.subscription') }}</th>
                                <th>{{ __('message.group') }}</th>
                                <th>{{ __('message.team_note') }}</th>
                                <th>{{ __('message.send_at') }}</th>
                                <th>{{ __('message.actions') }}</th>
                            @endif
                        </tr>
                    </thead>
                </table>
            </div>
            @include('client_check_in.partials.empty')
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="cciSelectAll"></th>
                            <th>#</th>
                            @if($tab === 'submitted')
                                <th>{{ __('message.user') }}</th>
                                <th>{{ __('message.client_mobile') }}</th>
                                <th>{{ __('message.group') }}</th>
                                <th>{{ __('message.subscription') }}</th>
                                <th>{{ __('message.check_in') }}</th>
                                <th>{{ __('message.next_check_in') }}</th>
                                <th>{{ __('message.related_programs') }}</th>
                                <th>{{ __('message.submitted_at') }}</th>
                                <th>{{ __('message.note') }}</th>
                                <th>{{ __('message.label') }}</th>
                                <th>{{ __('message.action') }}</th>
                            @elseif($tab === 'upcoming')
                                <th>{{ __('message.check_in') }}</th>
                                <th>{{ __('message.next_check_in') }}</th>
                                <th>{{ __('message.user') }}</th>
                                <th>{{ __('message.client_phone') }}</th>
                                <th>{{ __('message.injures') }}</th>
                                <th>{{ __('message.subscription') }}</th>
                                <th>{{ __('message.group') }}</th>
                                <th>{{ __('message.remaining_days') }}</th>
                                <th>{{ __('message.team_note') }}</th>
                                <th>{{ __('message.actions') }}</th>
                            @else
                                <th>{{ __('message.check_in') }}</th>
                                <th>{{ __('message.user') }}</th>
                                <th>{{ __('message.by') }}</th>
                                <th>{{ __('message.client_phone') }}</th>
                                <th>{{ __('message.subscription') }}</th>
                                <th>{{ __('message.group') }}</th>
                                <th>{{ __('message.team_note') }}</th>
                                <th>{{ __('message.send_at') }}</th>
                                <th>{{ __('message.actions') }}</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $i => $row)
                            @php
                                $sub = optional($row->client)->subscriptionPackage;
                                $subLabel = $sub
                                    ? (data_get($sub->package_data, 'name') ?: optional($sub->package)->name ?: __('message.subscription'))
                                    : __('message.no_subscription');
                            @endphp
                            <tr>
                                <td><input type="checkbox" class="cci-row"></td>
                                <td>{{ $rows->firstItem() + $i }}</td>
                                @if($tab === 'submitted')
                                    <td>{{ optional($row->client)->display_name ?: '—' }}</td>
                                    <td>{{ optional($row->client)->phone_number ?: '—' }}</td>
                                    <td>{{ optional(optional($row->client)->clientGroup)->name ?: '—' }}</td>
                                    <td><span class="badge bg-dark text-warning">{{ $subLabel }}</span></td>
                                    <td>{{ optional($row->checkIn)->name ?: '—' }}</td>
                                    <td>{{ optional($row->next_check_in_at)->format('Y-m-d') ?: '—' }}</td>
                                    <td>{{ optional(optional($row->checkIn)->relatedProgram)->name ?: '—' }}</td>
                                    <td>{{ optional($row->submitted_at)->format('Y-m-d H:i') ?: '—' }}</td>
                                    <td>{{ $row->note ?: '—' }}</td>
                                    <td>{{ optional($row->label)->display_name ?? optional($row->label)->name ?? '—' }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('client-check-in.destroy', $row->id) }}" onsubmit="return confirm(@json(__('message.delete_msg')))">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger" type="submit">{{ __('message.delete') }}</button>
                                        </form>
                                    </td>
                                @elseif($tab === 'upcoming')
                                    <td>{{ optional($row->checkIn)->name ?: '—' }}</td>
                                    <td>{{ optional($row->next_check_in_at)->format('Y-m-d') ?: '—' }}</td>
                                    <td>{{ optional($row->client)->display_name ?: '—' }}</td>
                                    <td>{{ optional($row->client)->phone_number ?: '—' }}</td>
                                    <td>—</td>
                                    <td><span class="badge bg-dark text-warning">{{ $subLabel }}</span></td>
                                    <td>{{ optional(optional($row->client)->clientGroup)->name ?: '—' }}</td>
                                    <td>{{ $row->remainingDays() }}</td>
                                    <td>{{ $row->team_note ?: '—' }}</td>
                                    <td class="d-flex gap-1">
                                        <form method="POST" action="{{ route('client-check-in.mark-submitted', $row->id) }}">@csrf<button class="btn btn-sm btn-success" type="submit">{{ __('message.mark_submitted') }}</button></form>
                                        <form method="POST" action="{{ route('client-check-in.destroy', $row->id) }}" onsubmit="return confirm(@json(__('message.delete_msg')))">@csrf @method('DELETE')<button class="btn btn-sm btn-danger" type="submit">{{ __('message.delete') }}</button></form>
                                    </td>
                                @else
                                    <td>{{ optional($row->checkIn)->name ?: '—' }}</td>
                                    <td>{{ optional($row->client)->display_name ?: '—' }}</td>
                                    <td>{{ optional($row->assignee)->display_name ?: '—' }}</td>
                                    <td>{{ optional($row->client)->phone_number ?: '—' }}</td>
                                    <td><span class="badge bg-dark text-warning">{{ $subLabel }}</span></td>
                                    <td>{{ optional(optional($row->client)->clientGroup)->name ?: '—' }}</td>
                                    <td>{{ $row->team_note ?: '—' }}</td>
                                    <td>{{ optional($row->send_at)->format('Y-m-d H:i') ?: '—' }}</td>
                                    <td class="d-flex gap-1">
                                        <form method="POST" action="{{ route('client-check-in.mark-submitted', $row->id) }}">@csrf<button class="btn btn-sm btn-success" type="submit">{{ __('message.mark_submitted') }}</button></form>
                                        <form method="POST" action="{{ route('client-check-in.destroy', $row->id) }}" onsubmit="return confirm(@json(__('message.delete_msg')))">@csrf @method('DELETE')<button class="btn btn-sm btn-danger" type="submit">{{ __('message.delete') }}</button></form>
                                    </td>
                                @endif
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
