<x-app-layout>
<div class="mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <h4 class="mb-0">{{ $pageTitle }}</h4>
    <div class="btn-group">
        <a href="{{ route('plan-end.upcoming') }}" class="btn btn-sm btn-outline-secondary">{{ __('message.upcoming') }}</a>
        <a href="{{ route('plan-end.submitted') }}" class="btn btn-sm btn-outline-secondary">{{ __('message.submitted') }}</a>
        <a href="{{ route('plan-end.settings') }}" class="btn btn-sm btn-dark text-warning">{{ __('message.settings') }}</a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">{{ __('message.plan_end_form_settings') }}</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('plan-end.settings.update') }}" class="row g-3">
            @csrf
            <div class="col-md-6">
                <label class="form-label">{{ __('message.form_on_diet_plan_end') }}</label>
                <select name="diet_end_check_in_id" class="form-control select2js">
                    <option value="">{{ __('message.select_name', ['select' => __('message.check_in')]) }}</option>
                    @foreach($checkIns as $id => $name)
                        <option value="{{ $id }}" @selected((int) $dietFormId === (int) $id)>{{ $name }}</option>
                    @endforeach
                </select>
                <small class="text-muted">{{ __('message.plan_end_form_hint') }}</small>
            </div>
            <div class="col-md-6">
                <label class="form-label">{{ __('message.form_on_workout_plan_end') }}</label>
                <select name="workout_end_check_in_id" class="form-control select2js">
                    <option value="">{{ __('message.select_name', ['select' => __('message.check_in')]) }}</option>
                    @foreach($checkIns as $id => $name)
                        <option value="{{ $id }}" @selected((int) $workoutFormId === (int) $id)>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-dark text-warning">{{ __('message.save') }}</button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>
