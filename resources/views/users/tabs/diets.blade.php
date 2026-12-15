@php
    $rows = $assignedDiets ?? collect();
@endphp
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('message.diets') }}</h5>
        <a href="{{ route('add.assigndiet', $data->id) }}" class="btn btn-sm btn-dark text-warning">+ {{ __('message.assign_diet') }}</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('message.title') }}</th>
                        <th>{{ __('message.days') }}</th>
                        <th>{{ __('message.end_date') }}</th>
                        <th>{{ __('message.calories') }}</th>
                        <th>{{ __('message.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $i => $diet)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $diet->title }}</td>
                            <td>{{ $diet->total_time }} {{ __('message.days') }}</td>
                            <td>{{ $diet->ends_at ? $diet->ends_at->format('Y-m-d') : '—' }}</td>
                            <td>{{ $diet->calories }}</td>
                            <td class="d-flex gap-1">
                                @can('diet-list')
                                    <a href="{{ route('diet.pdf', $diet->id) }}" class="btn btn-sm btn-outline-info">PDF</a>
                                @endcan
                                @can('diet-edit')
                                    <a href="{{ route('diet.edit', $diet->id) }}" class="btn btn-sm btn-outline-success">{{ __('message.edit') }}</a>
                                @endcan
                                @can('diet-delete')
                                    <form method="POST" action="{{ route('diet.destroy', $diet->id) }}" onsubmit="return confirm(@json(__('message.delete_msg')))">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('message.delete') }}</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">{{ __('message.no_data_yet') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
