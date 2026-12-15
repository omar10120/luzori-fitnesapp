@php $plans = $assignedDiets ?? collect(); @endphp
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="btn-group">
        <span class="btn btn-sm btn-dark text-warning">{{ __('message.all') }}</span>
        <span class="btn btn-sm btn-outline-secondary">{{ __('message.active') }}</span>
        <span class="btn btn-sm btn-outline-secondary">{{ __('message.templates') }}</span>
        <span class="btn btn-sm btn-outline-secondary">{{ __('message.drafts') }}</span>
    </div>
    <input type="text" class="form-control form-control-sm" style="max-width:240px" placeholder="{{ __('message.search') }}...">
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <a href="{{ route('add.assigndiet', $data->id) }}" class="card border-0 shadow-sm h-100 text-decoration-none text-dark">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width:48px;height:48px;font-size:1.4rem">+</div>
                <div>
                    <div class="fw-semibold">{{ __('message.create_new_plan') }}</div>
                    <div class="text-muted small">{{ __('message.create_new_plan_hint') }}</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width:48px;height:48px">%</div>
                <div>
                    <div class="fw-semibold">{{ __('message.create_from_calculator') }}</div>
                    <div class="text-muted small">{{ __('message.create_from_calculator_hint') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    @forelse($plans as $diet)
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h5 class="mb-1">{{ $diet->title }}</h5>
                            <span class="badge bg-success">{{ __('message.active') }}</span>
                            <span class="badge bg-secondary">{{ __('message.template') }}</span>
                        </div>
                        <div class="d-flex gap-1">
                            @can('diet-edit')
                                <a href="{{ route('diet.edit', $diet->id) }}" class="btn btn-sm btn-light">✎</a>
                            @endcan
                            @can('diet-list')
                                <a href="{{ route('diet.pdf', $diet->id) }}" class="btn btn-sm btn-light">⬇</a>
                            @endcan
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-3 small mb-2">
                        <span><strong>kcal</strong> {{ $diet->calories ?? 0 }}</span>
                        <span><strong>P</strong> {{ $diet->protein ?? 0 }}g</span>
                        <span><strong>C</strong> {{ $diet->carbs ?? 0 }}g</span>
                        <span><strong>F</strong> {{ $diet->fat ?? 0 }}g</span>
                    </div>
                    <div class="text-muted small">
                        {{ $diet->total_time ?: 0 }} {{ __('message.days') }}
                        · {{ __('message.updated') }} {{ optional($diet->updated_at)->diffForHumans() }}
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center text-muted py-5">{{ __('message.no_data_yet') }}</div>
            </div>
        </div>
    @endforelse
</div>
