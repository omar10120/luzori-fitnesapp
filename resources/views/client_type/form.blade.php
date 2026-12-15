<x-app-layout :assets="$assets ?? []">
@php $id = $id ?? null; @endphp
@if(isset($id))
    {{ html()->modelForm($data, 'PATCH', route('client-type.update', $id))->open() }}
@else
    {{ html()->form('POST', route('client-type.store'))->open() }}
@endif
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h4 class="card-title mb-0">{{ $pageTitle }}</h4>
                <a href="{{ route('client-type.index') }}" class="btn btn-sm btn-secondary">{{ __('message.close') }}</a>
            </div>
            <div class="card-body">
                <div class="form-group mb-3">
                    {{ html()->label(__('message.name').' <span class="text-danger">*</span>')->class('form-control-label') }}
                    {{ html()->text('name', old('name', $data->name ?? null))
                        ->class('form-control')
                        ->attribute('required', 'required')
                        ->placeholder(__('message.name')) }}
                </div>
                <input type="hidden" name="status" value="active">
                <div class="text-end">
                    <a href="{{ route('client-type.index') }}" class="btn btn-light">{{ __('message.cancel') }}</a>
                    {{ html()->submit(__('message.save'))->class('btn btn-dark') }}
                </div>
            </div>
        </div>
    </div>
</div>
{{ html()->form()->close() }}
</x-app-layout>
