<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0">{{ __('message.meal_gallery') }}</h5>
        <div class="d-flex gap-2 align-items-center">
            <input type="text" class="form-control form-control-sm" style="max-width:180px" placeholder="{{ __('message.search') }}">
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">{{ __('message.print') }}</button>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('message.type') }}</th>
                        <th>{{ __('message.image') }}</th>
                        <th>{{ __('message.date') }}</th>
                        <th>{{ __('message.related') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(($mealGallery ?? collect()) as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $row->type ?? '—' }}</td>
                            <td>—</td>
                            <td>{{ $row->date ?? '—' }}</td>
                            <td>{{ $row->related ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">{{ __('message.there_is_no_data') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
