<div class="table-responsive">
    <table class="table table-bordered mb-0">
        <thead>
            <tr>
                <th>{{ __('message.id') }}</th>
                <th>{{ __('message.note') }}</th>
                <th>{{ __('message.call_date') }}</th>
                <th>{{ __('message.user') }}</th>
                <th>{{ __('message.min') }}</th>
                <th>{{ __('message.sections') }}</th>
                <th>{{ __('message.agent_name') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($calls as $call)
                <tr>
                    <td>{{ $call->id }}</td>
                    <td>{{ $call->note ?: '—' }}</td>
                    <td>{{ optional($call->call_date)->format('Y-m-d H:i') ?: '—' }}</td>
                    <td>{{ $user->display_name }}</td>
                    <td>{{ $call->minutes ?? '—' }}</td>
                    <td>{{ $call->sections ?: '—' }}</td>
                    <td>{{ optional($call->agent)->display_name ?: '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">{{ __('message.no_calls') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
