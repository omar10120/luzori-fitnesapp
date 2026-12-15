<x-app-layout :assets="$assets ?? []">
@php $id = $id ?? null; @endphp
@if(isset($id))
    {{ html()->modelForm($data, 'PATCH', route('reminder-type.update', $id))->open() }}
@else
    {{ html()->form('POST', route('reminder-type.store'))->open() }}
@endif
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h4 class="card-title mb-0">{{ $pageTitle }}</h4>
                <a href="{{ route('reminder-type.index') }}" class="btn btn-sm btn-secondary">{{ __('message.close') }}</a>
            </div>
            <div class="card-body">
                <div class="form-group mb-3">
                    {{ html()->label(__('message.name').' <span class="text-danger">*</span>')->class('form-control-label') }}
                    {{ html()->text('name', old('name', $data->name ?? null))
                        ->class('form-control')
                        ->attribute('required', 'required')
                        ->placeholder(__('message.name')) }}
                </div>
                <div class="form-group mb-3">
                    {{ html()->label(__('message.color').' <span class="text-danger">*</span>')->class('form-control-label') }}
                    <div class="d-flex align-items-center gap-2">
                        <input type="color" name="color" id="reminder-type_color" class="form-control form-control-color"
                            value="{{ old('color', $data->color ?? '#FACC15') }}" required style="width:60px;height:42px;padding:2px">
                        <input type="text" class="form-control" id="reminder-type_color_text" value="{{ old('color', $data->color ?? '#FACC15') }}" maxlength="20">
                    </div>
                </div>
                <input type="hidden" name="status" value="active">
                <div class="text-end">
                    <a href="{{ route('reminder-type.index') }}" class="btn btn-light">{{ __('message.cancel') }}</a>
                    {{ html()->submit(__('message.save'))->class('btn btn-dark') }}
                </div>
            </div>
        </div>
    </div>
</div>
{{ html()->form()->close() }}
<script>
$('#reminder-type_color').on('input', function () { $('#reminder-type_color_text').val(this.value); });
$('#reminder-type_color_text').on('input', function () {
    if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { $('#reminder-type_color').val(this.value); }
});
</script>
</x-app-layout>
