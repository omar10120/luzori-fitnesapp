<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('message.injuries') }}</h5>
        <a href="{{ route('client-injury.create', ['user_id' => $data->id, 'redirect' => 'profile']) }}" class="btn btn-sm btn-dark text-warning">+ {{ __('message.add_injury') }}</a>
    </div>
    <div class="card-body">
        @if(($injuries ?? collect())->isEmpty())
            <div class="text-center text-muted py-5">
                <div class="display-6 fw-bold">{{ __('message.oops') }}</div>
                <div>{{ __('message.no_data_yet') }}</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('message.injures') }}</th>
                            <th>{{ __('message.reassessment_date') }}</th>
                            <th>{{ __('message.reassessment_status') }}</th>
                            <th>{{ __('message.notes') }}</th>
                            <th>{{ __('message.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($injuries as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ optional($row->injure)->display_name ?: '—' }}</td>
                                <td>{{ optional($row->reassessment_date)->format('Y-m-d') ?: '—' }}</td>
                                <td>{{ $row->reassessment_status ? __('message.reassessment_'.$row->reassessment_status) : '—' }}</td>
                                <td>{{ $row->notes ?: '—' }}</td>
                                <td class="d-flex gap-1">
                                    <a href="{{ route('client-injury.edit', $row->id) }}" class="btn btn-sm btn-outline-primary">{{ __('message.edit') }}</a>
                                    <form method="POST" action="{{ route('client-injury.destroy', $row->id) }}" onsubmit="return confirm(@json(__('message.delete_msg')))">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="redirect" value="profile">
                                        <input type="hidden" name="user_id" value="{{ $data->id }}">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('message.delete') }}</button>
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
