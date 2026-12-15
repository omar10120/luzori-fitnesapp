<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('message.weight_log') }}</h5>
        <button type="button" class="btn btn-sm btn-dark text-warning" data-bs-toggle="modal" data-bs-target="#addWeightLogModal">+ {{ __('message.add_weight') }}</button>
    </div>
    <div class="card-body">
        @if(($weightLogs ?? collect())->isEmpty())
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
                            <th>{{ __('message.date') }}</th>
                            <th>{{ __('message.weight') }}</th>
                            <th>{{ __('message.unit') }}</th>
                            <th>{{ __('message.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($weightLogs as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $row->date ?: '—' }}</td>
                                <td>{{ $row->value }}</td>
                                <td>{{ $row->unit ?: 'kg' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('client-weight-log.destroy', [$data->id, $row->id]) }}" onsubmit="return confirm(@json(__('message.delete_msg')))">
                                        @csrf @method('DELETE')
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

<div class="modal fade" id="addWeightLogModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('client-weight-log.store', $data->id) }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">{{ __('message.add_weight') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">{{ __('message.date') }}</label>
                    <input type="date" name="date" class="form-control" value="{{ now()->toDateString() }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('message.weight') }}</label>
                    <input type="number" step="0.01" name="value" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('message.unit') }}</label>
                    <select name="unit" class="form-control">
                        <option value="kg">kg</option>
                        <option value="lb">lb</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('message.close') }}</button>
                <button type="submit" class="btn btn-dark text-warning">{{ __('message.save') }}</button>
            </div>
        </form>
    </div>
</div>
