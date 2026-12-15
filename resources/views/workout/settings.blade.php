<x-app-layout :assets="$assets ?? []">
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">{{ $pageTitle }}</h4>
                </div>
                <div class="card-body">
                    {{ html()->form('POST', route('workout-settings.update'))->open() }}
                    @csrf

                    <div class="form-group mb-4" style="max-width: 420px;">
                        {{ html()->label(__('message.default_reps_type'), 'default_reps_type')->class('form-control-label fw-bold') }}
                        <select name="default_reps_type" id="default_reps_type" class="form-control">
                            <option value="">{{ __('message.select_default_reps_type') }}</option>
                            @foreach($repsTypes as $value => $label)
                                <option value="{{ $value }}" @selected(($settings['default_reps_type'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-4" style="max-width: 420px;">
                        {{ html()->label(__('message.default_fitness_reps_type'), 'default_fitness_reps_type')->class('form-control-label fw-bold') }}
                        <select name="default_fitness_reps_type" id="default_fitness_reps_type" class="form-control">
                            <option value="">{{ __('message.select_default_fitness_reps_type') }}</option>
                            @foreach($fitnessRepsTypes as $value => $label)
                                <option value="{{ $value }}" @selected(($settings['default_fitness_reps_type'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-dark">
                        {{ __('message.save') }}
                    </button>

                    {{ html()->form()->close() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
