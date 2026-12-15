<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('message.observations') }}</h5>
        <button type="button" class="btn btn-sm btn-dark text-warning" data-bs-toggle="modal" data-bs-target="#addObservationModal">+ {{ __('message.add_observation') }}</button>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @forelse($observations as $obs)
                <div class="col-md-6">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <div class="fw-semibold">{{ optional($obs->created_at)->toDateString() }}</div>
                                <span class="badge bg-warning text-dark">{{ optional($obs->creator)->display_name ?: '—' }}</span>
                            </div>
                            <div class="d-flex gap-1">
                                <form method="POST" action="{{ route('client-observation.destroy', [$data->id, $obs->id]) }}" onsubmit="return confirm(@json(__('message.delete_msg')))">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">🗑</button>
                                </form>
                            </div>
                        </div>
                        <p class="mb-2">{{ $obs->body }}</p>
                        <small class="text-muted">{{ __('message.related_program') }}: {{ $obs->related_program ?: '—' }}</small>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">{{ __('message.no_data_yet') }}</div>
            @endforelse
        </div>
    </div>
</div>

<div class="modal fade" id="addObservationModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('client-observation.store', $data->id) }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">{{ __('message.add_observation') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">{{ __('message.observation') }}</label>
                    <textarea name="body" class="form-control" rows="4" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('message.related_program') }}</label>
                    <select name="related_program" class="form-control">
                        <option value="">—</option>
                        <option value="workout">workout</option>
                        <option value="diet">diet</option>
                        <option value="other">other</option>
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
