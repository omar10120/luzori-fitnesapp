<x-app-layout :assets="$assets ?? []">
    <div>
        @php $id = $id ?? null; @endphp
        @if(isset($id))
            {{ html()->modelForm($data, 'PATCH', route('resistance-category.update', $id))->open() }}
        @else
            {{ html()->form('POST', route('resistance-category.store'))->open() }}
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">{{ $pageTitle }}</h4>
                        <a href="{{ route('resistance-category.index') }}" class="btn btn-sm btn-secondary">{{ __('message.close') }}</a>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            {{ html()->label(__('message.name').' <span class="text-danger">*</span>', 'name')->class('form-control-label') }}
                            {{ html()->text('name', old('name', isset($data) ? $data->name : null))
                                ->class('form-control')
                                ->attribute('placeholder', __('message.enter_name', ['name' => __('message.name')]))
                                ->attribute('required', 'required') }}
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('resistance-category.index') }}" class="btn btn-light">{{ __('message.close') }}</a>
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
