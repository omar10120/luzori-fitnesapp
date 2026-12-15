<x-app-layout :assets="$assets ?? []">
@php $id = $id ?? null; @endphp
@if(isset($id))
    {{ html()->modelForm($data, 'PATCH', route('client-general-file.update', $id))->attribute('enctype', 'multipart/form-data')->open() }}
@else
    {{ html()->form('POST', route('client-general-file.store'))->attribute('enctype', 'multipart/form-data')->open() }}
@endif
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h4 class="card-title mb-0">{{ $pageTitle }}</h4>
                <a href="{{ route('client-general-file.index') }}" class="btn btn-sm btn-secondary">{{ __('message.close') }}</a>
            </div>
            <div class="card-body">
                <div class="form-group mb-3">
                    {{ html()->label(__('message.program'), 'program')->class('form-control-label') }}
                    {{ html()->text('program', old('program', $data->program ?? null))->class('form-control') }}
                </div>
                <div class="form-group mb-3">
                    {{ html()->label(__('message.type'), 'type')->class('form-control-label') }}
                    {{ html()->text('type', old('type', $data->type ?? null))->class('form-control')->placeholder('pdf / image / doc') }}
                </div>
                <div class="form-group mb-3">
                    {{ html()->label(__('message.file').(isset($id) ? '' : ' *'), 'file')->class('form-control-label') }}
                    <input type="file" name="file" class="form-control" {{ isset($id) ? '' : 'required' }}>
                    @if(isset($data) && $data->file_name)
                        <small class="text-muted d-block mt-1">{{ $data->file_name }}</small>
                    @endif
                </div>
                <input type="hidden" name="status" value="active">
                <div class="text-end">
                    <a href="{{ route('client-general-file.index') }}" class="btn btn-light">{{ __('message.cancel') }}</a>
                    {{ html()->submit(__('message.save'))->class('btn btn-dark text-warning') }}
                </div>
            </div>
        </div>
    </div>
</div>
{{ html()->form()->close() }}
</x-app-layout>
