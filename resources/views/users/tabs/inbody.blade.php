<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('message.inbody_data') }}</h5>
        <button type="button" class="btn btn-sm btn-dark text-warning" data-bs-toggle="modal" data-bs-target="#addInbodyModal">+ {{ __('message.add_inbody') }}</button>
    </div>
    <div class="card-body">
        @if(($inbodyRecords ?? collect())->isEmpty())
            <div class="text-muted py-4">
                {{-- empty content area matching FitXpert blank Inbody Data --}}
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('message.date') }}</th>
                            <th>{{ __('message.weight') }}</th>
                            <th>{{ __('message.body_fat') }}</th>
                            <th>{{ __('message.muscle_mass') }}</th>
                            <th>BMI</th>
                            <th>{{ __('message.visceral_fat') }}</th>
                            <th>{{ __('message.notes') }}</th>
                            <th>{{ __('message.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inbodyRecords as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ optional($row->recorded_at)->format('Y-m-d') ?: '—' }}</td>
                                <td>{{ $row->weight ?? '—' }}</td>
                                <td>{{ $row->body_fat ?? '—' }}</td>
                                <td>{{ $row->muscle_mass ?? '—' }}</td>
                                <td>{{ $row->bmi ?? '—' }}</td>
                                <td>{{ $row->visceral_fat ?? '—' }}</td>
                                <td>{{ $row->notes ?: '—' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('client-inbody.destroy', [$data->id, $row->id]) }}" onsubmit="return confirm(@json(__('message.delete_msg')))">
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

<div class="modal fade" id="addInbodyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('client-inbody.store', $data->id) }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">{{ __('message.add_inbody') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('message.date') }}</label>
                        <input type="date" name="recorded_at" class="form-control" value="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('message.weight') }}</label>
                        <input type="number" step="0.01" name="weight" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('message.body_fat') }}</label>
                        <input type="number" step="0.01" name="body_fat" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('message.muscle_mass') }}</label>
                        <input type="number" step="0.01" name="muscle_mass" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">BMI</label>
                        <input type="number" step="0.01" name="bmi" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('message.visceral_fat') }}</label>
                        <input type="number" step="0.01" name="visceral_fat" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">{{ __('message.notes') }}</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('message.close') }}</button>
                <button type="submit" class="btn btn-dark text-warning">{{ __('message.save') }}</button>
            </div>
        </form>
    </div>
</div>
