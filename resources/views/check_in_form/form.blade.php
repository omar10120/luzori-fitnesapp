<x-app-layout :assets="$assets ?? []">
@php
    $id = $id ?? null;
    $selectedQuestions = old('questions', $selectedQuestions ?? []);
@endphp

@if(isset($id))
    {{ html()->modelForm($data, 'PATCH', route('check-in-form.update', $id))->open() }}
@else
    {{ html()->form('POST', route('check-in-form.store'))->open() }}
@endif

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">{{ $pageTitle }}</h4>
                <a href="{{ route('check-in-form.index') }}" class="btn btn-sm btn-secondary">{{ __('message.cancel') }}</a>
            </div>
            <div class="card-body">
                <h5 class="mb-3">{{ __('message.main_information') }}</h5>
                <div class="row">
                    <div class="form-group col-md-12 mb-3">
                        {{ html()->label(__('message.name').' <span class="text-danger">*</span>')->class('form-control-label') }}
                        {{ html()->text('name', old('name', $data->name ?? null))
                            ->class('form-control')
                            ->placeholder(__('message.please_input'))
                            ->attribute('required', 'required') }}
                    </div>
                    <div class="form-group col-md-6 mb-3">
                        {{ html()->label(__('message.check_in_type').' <span class="text-danger">*</span>')->class('form-control-label') }}
                        {{ html()->select('check_in_type_id', $types->prepend(__('message.please_select'), ''), old('check_in_type_id', $data->check_in_type_id ?? null))
                            ->class('form-control select2js')
                            ->attribute('required', 'required') }}
                    </div>
                    <div class="form-group col-md-6 mb-3">
                        {{ html()->label(__('message.language'))->class('form-control-label') }}
                        {{ html()->select('language', ['en' => 'English', 'ar' => 'Arabic'], old('language', $data->language ?? 'en'))
                            ->class('form-control') }}
                    </div>
                    <input type="hidden" name="status" value="active">
                </div>

                <hr>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">{{ __('message.questions') }}</h5>
                    <a href="{{ route('check-in-question.create') }}" class="btn btn-sm btn-outline-dark" target="_blank">+</a>
                </div>

                <div class="form-group mb-3">
                    {{ html()->select('questions[]', $questions, $selectedQuestions)
                        ->class('form-control select2js')
                        ->attribute('multiple', 'multiple')
                        ->attribute('data-placeholder', __('message.select_name', ['select' => __('message.questions')])) }}
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('check-in-form.index') }}" class="btn btn-light">{{ __('message.cancel') }}</a>
                    <a href="{{ route('check-in-question.create') }}" class="btn btn-outline-dark" target="_blank">{{ __('message.add_question') }}</a>
                    {{ html()->submit(__('message.save'))->class('btn btn-dark') }}
                </div>
            </div>
        </div>
    </div>
</div>

{{ html()->form()->close() }}
</x-app-layout>
