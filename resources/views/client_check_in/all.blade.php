<x-app-layout>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">{{ $pageTitle }}</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item">{{ __('message.dashboard') }}</li><li class="breadcrumb-item active">{{ $pageTitle }}</li></ol></nav>
    </div>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">{{ __('message.date_from') }}</label>
                <input type="date" name="from" value="{{ $from }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('message.date_to') }}</label>
                <input type="date" name="to" value="{{ $to }}" class="form-control">
            </div>
            <div class="col-md-6 d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-dark text-warning">{{ __('message.save_filter') }}</button>
                <button type="submit" class="btn btn-dark text-warning">{{ __('message.filter') }}</button>
                <a href="{{ route('client-check-in.all') }}" class="btn btn-link">{{ __('message.reset') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-2">
            <button type="button" class="btn btn-light btn-sm" onclick="window.print()">{{ __('message.print') }}</button>
        </div>
        @if($rows->isEmpty())
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('message.user') }}</th>
                            <th>{{ __('message.check_in') }}</th>
                            <th>{{ __('message.since') }}</th>
                            <th>{{ __('message.submitted_at') }}</th>
                            <th>{{ __('message.actions') }}</th>
                        </tr>
                    </thead>
                </table>
            </div>
            <p class="text-center text-muted my-4">{{ __('message.there_is_no_data') }}</p>
            <div class="text-muted">{{ __('message.showing_no_records') }}</div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('message.user') }}</th>
                            <th>{{ __('message.check_in') }}</th>
                            <th>{{ __('message.since') }}</th>
                            <th>{{ __('message.submitted_at') }}</th>
                            <th>{{ __('message.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $row)
                            <tr>
                                <td>{{ optional($row->client)->display_name ?: '—' }}</td>
                                <td>{{ optional($row->checkIn)->name ?: '—' }}</td>
                                <td>{{ optional($row->created_at)->diffForHumans() }}</td>
                                <td>{{ optional($row->submitted_at)->format('Y-m-d H:i') ?: '—' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('client-check-in.destroy', $row->id) }}" class="d-inline" onsubmit="return confirm(@json(__('message.delete_msg')))">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">{{ __('message.delete') }}</button>
                                    </form>
                                </td>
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
