<x-app-layout :assets="$assets ?? []">
@php $id = $id ?? null; @endphp
@if(isset($id)) {{ html()->modelForm($data, 'PATCH', route('check-in-type.update', $id))->open() }}
@else {{ html()->form('POST', route('check-in-type.store'))->open() }} @endif
<div class="row justify-content-center"><div class="col-lg-6"><div class="card">
<div class="card-header d-flex justify-content-between"><h4 class="card-title mb-0">{{ $pageTitle }}</h4>
<a href="{{ route('check-in-type.index') }}" class="btn btn-sm btn-secondary">{{ __('message.close') }}</a></div>
<div class="card-body">
<div class="form-group mb-3">{{ html()->label(__('message.name_ar'))->class('form-control-label') }}{{ html()->text('name_ar', old('name_ar', $data->name_ar ?? null))->class('form-control') }}</div>
<div class="form-group mb-3">{{ html()->label(__('message.name_en').' *')->class('form-control-label') }}{{ html()->text('name_en', old('name_en', $data->name_en ?? null))->class('form-control')->attribute('required','required') }}</div>
<div class="form-group mb-3">{{ html()->label(__('message.status'))->class('form-control-label') }}{{ html()->select('status', ['active'=>__('message.active'),'inactive'=>__('message.inactive')], old('status', $data->status ?? 'active'))->class('form-control') }}</div>
<div class="text-end">{{ html()->submit(__('message.save'))->class('btn btn-dark') }}</div>
</div></div></div></div>
{{ html()->form()->close() }}
</x-app-layout>
