@php
    $planType = $planType ?? 'resistance';
    $createRoute = match ($planType) {
        'fitness' => route('fitness-plan.create', ['user_id' => $data->id]),
        'mobility' => route('mobility-plan.create', ['user_id' => $data->id]),
        default => route('workout.create', ['user_id' => $data->id]),
    };
    $heading = match ($planType) {
        'fitness' => __('message.fitness_plans'),
        'mobility' => __('message.mobility_plans'),
        default => __('message.resistances_plans'),
    };
    $createLabel = match ($planType) {
        'fitness' => __('message.create_fitness'),
        'mobility' => __('message.create_mobility_plan'),
        default => __('message.create_resistance'),
    };
    $q = request('q');
    $rows = ($workoutPlans ?? collect())->when($q, function ($c) use ($q) {
        return $c->filter(fn ($w) => stripos((string) $w->title, $q) !== false);
    })->values();
    $subLabel = ($activeSubscription ?? null)
        ? (data_get($activeSubscription->package_data, 'name') ?: optional($activePackage)->name ?: __('message.subscription'))
        : __('message.no_subscription');
@endphp
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0">{{ $heading }}</h5>
        <a href="{{ $createRoute }}" class="btn btn-sm btn-dark text-warning">+ {{ $createLabel }}</a>
    </div>
    <div class="card-body">
        <form method="GET" class="d-flex flex-wrap gap-2 mb-3 align-items-center">
            <input type="text" name="q" value="{{ $q }}" class="form-control" style="max-width:220px" placeholder="{{ __('message.search') }}">
            <button type="submit" class="btn btn-outline-secondary btn-sm">{{ __('message.filter') }}</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()">{{ __('message.print') }}</button>
            <select class="form-control form-control-sm" style="max-width:90px" onchange="this.form.submit()" name="per_page">
                @foreach([10,25,50] as $n)
                    <option value="{{ $n }}" @selected((int) request('per_page', 10) === $n)>{{ $n }}</option>
                @endforeach
            </select>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('message.title') }}</th>
                        <th>{{ __('message.client_name') }}</th>
                        <th>{{ __('message.group') }}</th>
                        <th>{{ __('message.injuries') }}</th>
                        <th>{{ __('message.subscription') }}</th>
                        <th>{{ __('message.created_by') }}</th>
                        <th>{{ __('message.note') }}</th>
                        <th>{{ __('message.categories') }}</th>
                        <th>{{ __('message.since') }}</th>
                        <th>{{ __('message.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $i => $workout)
                        @php
                            $editRoute = match ($workout->plan_type ?: 'resistance') {
                                'fitness' => route('fitness-plan.edit', $workout->id),
                                'mobility' => route('mobility-plan.edit', $workout->id),
                                default => route('workout.edit', $workout->id),
                            };
                            $category = match ($workout->plan_type) {
                                'fitness' => optional($workout->fitnessCategory)->name,
                                'mobility' => optional($workout->mobilityCategory)->name,
                                default => null,
                            };
                            $injuryNames = ($clientInjuries ?? collect())->map(fn ($r) => optional($r->injure)->display_name)->filter()->implode(', ');
                        @endphp
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $workout->title }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ getSingleMedia($data, 'profile_image') }}" class="rounded-circle" style="width:28px;height:28px;object-fit:cover" alt="">
                                    <span>{{ $data->display_name }}</span>
                                </div>
                            </td>
                            <td>{{ optional($data->clientGroup)->name ?: '—' }}</td>
                            <td>{{ $injuryNames !== '' ? $injuryNames : '---' }}</td>
                            <td><span class="badge bg-dark text-warning">{{ $subLabel }}</span></td>
                            <td>—</td>
                            <td>{{ $workout->description ? \Illuminate\Support\Str::limit(strip_tags($workout->description), 40) : '---' }}</td>
                            <td>{{ $category ?: '' }}</td>
                            <td>
                                <div>{{ optional($workout->created_at)->diffForHumans() }}</div>
                                <small class="text-muted">{{ optional($workout->created_at)->toDateString() }}</small>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @can('workout-add')
                                        <a href="{{ route('workout.duplicate', $workout->id) }}" class="btn btn-sm btn-icon rounded-circle btn-warning" title="{{ __('message.duplicate') }}">⧉</a>
                                    @endcan
                                    @can('workout-list')
                                        <a href="{{ route('workout.pdf', $workout->id) }}" class="btn btn-sm btn-icon rounded-circle btn-info" title="{{ __('message.export_pdf') }}">⬇</a>
                                    @endcan
                                    @can('workout-edit')
                                        <a href="{{ $editRoute }}" class="btn btn-sm btn-icon rounded-circle btn-success" title="{{ __('message.edit') }}">✎</a>
                                    @endcan
                                    @can('workout-delete')
                                        <form method="POST" action="{{ route('workout.destroy', $workout->id) }}" class="d-inline" onsubmit="return confirm(@json(__('message.delete_msg')))">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-icon rounded-circle btn-danger" title="{{ __('message.delete') }}">🗑</button>
                                        </form>
                                    @endcan
                                    <a href="javascript:void(0)" class="btn btn-sm btn-icon rounded-circle btn-success open-client-calls" data-user-id="{{ $data->id }}" title="{{ __('message.client_calls') }}">☎</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">{{ __('message.no_data_yet') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
