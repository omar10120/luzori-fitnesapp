<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('message.pending_check_ins') }}</h5>
        <a href="{{ route('client-check-in.client', ['tab' => 'upcoming', 'q' => $data->id]) }}" class="btn btn-sm btn-dark text-warning">+ {{ __('message.request_check_ins') }}</a>
    </div>
    <div class="card-body">
        @if(($pendingCheckIns ?? collect())->isEmpty())
            <div class="text-center py-5">
                <div class="display-6 fw-bold">{{ __('message.oops') }}</div>
                <div class="text-muted">{{ __('message.no_pending_check_ins') }}</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('message.check_in') }}</th>
                            <th>{{ __('message.due_at') }}</th>
                            <th>{{ __('message.status') }}</th>
                            <th>{{ __('message.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingCheckIns as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ optional($row->checkIn)->name ?: '—' }}</td>
                                <td>{{ optional($row->due_at)->format('Y-m-d') ?: '—' }}</td>
                                <td>{{ __('message.cci_'.$row->status) }}</td>
                                <td>
                                    <form method="POST" action="{{ route('client-check-in.mark-submitted', $row->id) }}">@csrf
                                        <button class="btn btn-sm btn-success" type="submit">{{ __('message.mark_submitted') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
