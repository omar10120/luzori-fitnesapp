<x-app-layout :assets="$assets ?? []">
@php $id = $id ?? null; $selectedForms = old('forms', $selectedForms ?? []); @endphp
@if(isset($id)) {{ html()->modelForm($data, 'PATCH', route('check-in.update', $id))->open() }}
@else {{ html()->form('POST', route('check-in.store'))->open() }} @endif
<div class="row justify-content-center"><div class="col-lg-8"><div class="card">
<div class="card-header d-flex justify-content-between"><h4 class="card-title mb-0">{{ $pageTitle }}</h4>
<a href="{{ route('check-in.index') }}" class="btn btn-sm btn-secondary">{{ __('message.close') }}</a></div>
<div class="card-body">
<div class="row">
<div class="form-group col-md-6 mb-3">
{{ html()->label(__('message.name').' *')->class('form-control-label') }}
{{ html()->text('name', old('name', $data->name ?? null))->class('form-control')->placeholder(__('message.enter_name', ['name' => __('message.name')]))->attribute('required','required') }}
</div>
<div class="form-group col-md-6 mb-3">
{{ html()->label(__('message.request_every_days').' *')->class('form-control-label') }}
{{ html()->number('request_every_days', old('request_every_days', $data->request_every_days ?? 1))->class('form-control')->attribute('min',1)->attribute('required','required') }}
</div>
<div class="form-group col-md-6 mb-3">
{{ html()->label(__('message.related_program'))->class('form-control-label') }}
{{ html()->select('related_program_id', $programs->prepend(__('message.select_name',['select'=>__('message.related_program')]), ''), old('related_program_id', $data->related_program_id ?? null))->class('form-control select2js') }}
</div>
<div class="form-group col-md-6 mb-3">
{{ html()->label(__('message.language').' *')->class('form-control-label') }}
{{ html()->select('language', ['en'=>'English','ar'=>'Arabic'], old('language', $data->language ?? 'en'))->class('form-control') }}
</div>
<div class="form-group col-md-6 mb-3">
{{ html()->label(__('message.check_in_type').' *')->class('form-control-label') }}
{{ html()->select('check_in_type_id', $types->prepend(__('message.select_name',['select'=>__('message.check_in_type')]), ''), old('check_in_type_id', $data->check_in_type_id ?? null))->class('form-control select2js') }}
</div>
<div class="form-group col-md-6 mb-3">
{{ html()->label(__('message.check_in_next_assessment'))->class('form-control-label') }}
{{ html()->select('next_assessment_id', $checkIns->prepend(__('message.select_name',['select'=>__('message.check_in_next_assessment')]), ''), old('next_assessment_id', $data->next_assessment_id ?? null))->class('form-control select2js') }}
</div>
<div class="form-group col-md-6 mb-3">
<label class="form-control-label d-block">{{ __('message.send_automatic') }}</label>
<div class="form-check form-switch mt-2">
<input type="hidden" name="send_automatic" value="0">
<input type="checkbox" class="form-check-input" name="send_automatic" id="send_automatic" value="1" {{ old('send_automatic', isset($data) ? $data->send_automatic : false) ? 'checked' : '' }}>
</div>
</div>
<div class="form-group col-md-6 mb-3">
{{ html()->label(__('message.status'))->class('form-control-label') }}
{{ html()->select('status', ['active'=>__('message.active'),'inactive'=>__('message.inactive')], old('status', $data->status ?? 'active'))->class('form-control') }}
</div>
</div>

<div class="form-group mb-3">
<label class="form-control-label d-flex justify-content-between">
    <span>{{ __('message.check_in_form') }}</span>
    <span><input type="checkbox" id="select-all-forms"> {{ __('message.select_all') }}</span>
</label>
<div class="border rounded p-3" style="max-height:320px;overflow:auto">
@forelse($forms as $form)
<label class="d-flex align-items-center justify-content-between gap-2 mb-2 border-bottom pb-2">
<span class="d-flex align-items-center gap-2">
<input type="checkbox" class="form-check-input form-cb" name="forms[]" value="{{ $form->id }}" @checked(in_array($form->id, $selectedForms))>
<span>{{ $form->name }} ({{ strtoupper($form->language) }})</span>
</span>
</label>
@empty
<p class="mb-0 text-muted">{{ __('message.not_found_entry', ['name' => __('message.check_in_form')]) }}</p>
@endforelse
</div>
</div>

<div class="text-end">
<a href="{{ route('check-in.index') }}" class="btn btn-light">{{ __('message.back') }}</a>
{{ html()->submit(__('message.save'))->class('btn btn-dark') }}
</div>
</div></div></div></div>
{{ html()->form()->close() }}
<script>
$('#select-all-forms').on('change', function(){ $('.form-cb').prop('checked', this.checked); });
</script>
</x-app-layout>
