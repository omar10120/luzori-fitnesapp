<x-app-layout :assets="$assets ?? []">
    <div>
        @php $id = $id ?? null; @endphp
        @if(isset($id))
            {{ html()->modelForm($data, 'PATCH', route('resistance-technique.update', $id))->open() }}
        @else
            {{ html()->form('POST', route('resistance-technique.store'))->open() }}
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="header-title">
                            <h4 class="card-title mb-0">{{ $pageTitle }}</h4>
                        </div>
                        <a href="{{ route('resistance-technique.index') }}" class="btn btn-sm btn-secondary">{{ __('message.close') }}</a>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            {{ html()->label(__('message.name').' <span class="text-danger">*</span>', 'name')->class('form-control-label') }}
                            {{ html()->text('name', old('name', isset($data) ? $data->name : null))
                                ->class('form-control')
                                ->attribute('placeholder', __('message.enter_name', ['name' => __('message.name')]))
                                ->attribute('required', 'required') }}
                        </div>

                        <div class="form-group mb-3">
                            {{ html()->label(__('message.description'), 'description')->class('form-control-label') }}
                            {{ html()->textarea('description', old('description', isset($data) ? $data->description : null))
                                ->class('form-control')
                                ->attribute('rows', 4)
                                ->attribute('placeholder', __('message.enter_description')) }}
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" name="has_value" id="has_value" value="1"
                                {{ old('has_value', isset($data) ? $data->has_value : false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="has_value">{{ __('message.has_value') }}</label>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('resistance-technique.index') }}" class="btn btn-light">{{ __('message.close') }}</a>
                            {{ html()->submit(__('message.save'))->class('btn btn-dark') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(isset($id))
            {{ html()->closeModelForm() }}
        @else
            {{ html()->form()->close() }}
        @endif
    </div>
</x-app-layout>
