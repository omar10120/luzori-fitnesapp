<x-app-layout :assets="$assets ?? []">
@php
    $id = $id ?? null;
    $optionsText = old('options_text', isset($data) && is_array($data->options) ? implode("\n", $data->options) : '');
@endphp
@if(isset($id)) {{ html()->modelForm($data, 'PATCH', route('check-in-question.update', $id))->open() }}
@else {{ html()->form('POST', route('check-in-question.store'))->open() }} @endif
<div class="row justify-content-center"><div class="col-lg-7"><div class="card">
<div class="card-header d-flex justify-content-between"><h4 class="card-title mb-0">{{ $pageTitle }}</h4>
<a href="{{ route('check-in-question.index') }}" class="btn btn-sm btn-secondary">{{ __('message.close') }}</a></div>
<div class="card-body">
<div class="form-group mb-3">{{ html()->label(__('message.title').' *')->class('form-control-label') }}{{ html()->text('title', old('title', $data->title ?? null))->class('form-control')->attribute('required','required') }}</div>
<div class="form-group mb-3">{{ html()->label(__('message.slug'))->class('form-control-label') }}{{ html()->text('slug', old('slug', $data->slug ?? null))->class('form-control')->placeholder('num_meals') }}</div>
<div class="row">
<div class="form-group col-md-6 mb-3">{{ html()->label(__('message.question_type'))->class('form-control-label') }}
{{ html()->select('question_type', [
    'text' => 'TEXT',
    'number' => 'NUMBER',
    'radio' => 'RADIO',
    'select' => 'SELECT',
    'checkbox' => 'CHECKBOX',
    'file' => 'FILE',
    'date' => 'DATE',
    'textarea' => 'TEXTAREA',
], old('question_type', $data->question_type ?? 'text'))->class('form-control') }}</div>
<div class="form-group col-md-6 mb-3">{{ html()->label(__('message.language'))->class('form-control-label') }}
{{ html()->select('language', ['en'=>'English','ar'=>'Arabic'], old('language', $data->language ?? 'en'))->class('form-control') }}</div>
<div class="form-group col-md-6 mb-3">{{ html()->label(__('message.question_category'))->class('form-control-label') }}
{{ html()->select('label_id', $labels->prepend(__('message.select_name',['select'=>__('message.question_category')]), ''), old('label_id', $data->label_id ?? null))->class('form-control select2js') }}</div>
<div class="form-group col-md-6 mb-3">{{ html()->label(__('message.status'))->class('form-control-label') }}
{{ html()->select('status', ['active'=>__('message.active'),'inactive'=>__('message.inactive')], old('status', $data->status ?? 'active'))->class('form-control') }}</div>
</div>
<div class="form-group mb-3">{{ html()->label(__('message.options_one_per_line'))->class('form-control-label') }}
{{ html()->textarea('options_text', $optionsText)->class('form-control')->rows(4)->placeholder(__('message.options_one_per_line')) }}</div>
<div class="text-end">{{ html()->submit(__('message.save'))->class('btn btn-dark') }}</div>
</div></div></div></div>
{{ html()->form()->close() }}
</x-app-layout>
