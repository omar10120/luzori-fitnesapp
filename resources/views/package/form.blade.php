@php
    $id = $id ?? null;
    $selectedUsers = old('users', isset($data) ? $data->users()->pluck('users.id')->toArray() : []);
@endphp

<x-app-layout :assets="$assets ?? []">
    <div>
        @if(isset($id))
            {{ html()->modelForm($data, 'PATCH', route('package.update', $id))->attribute('enctype', 'multipart/form-data')->open() }}
        @else
            {{ html()->form('POST', route('package.store'))->attribute('enctype', 'multipart/form-data')->open() }}
        @endif

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="header-title">
                            <h4 class="card-title mb-0">{{ $pageTitle }}</h4>
                            <p class="mb-0 text-muted small mt-1">{{ __('message.package_form_hint') }}</p>
                        </div>
                        <a href="{{ route('package.index') }}" class="btn btn-sm btn-primary" role="button">{{ __('message.back') }}</a>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.name') . ' <span class="text-danger">*</span>', 'name')->class('form-control-label') }}
                                {{ html()->text('name', old('name', isset($data) ? $data->name : null))->placeholder(__('message.name'))->class('form-control')->attribute('required', 'required') }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.duration_unit') . ' <span class="text-danger">*</span>')->class('form-control-label') }}
                                {{ html()->select('duration_unit', ['monthly' => __('message.monthly'), 'yearly' => __('message.yearly')], old('duration_unit', isset($data) ? $data->duration_unit : 'monthly'))->class('form-control select2js')->attribute('required', 'required') }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.duration') . ' <span class="text-danger">*</span>')->class('form-control-label') }}
                                {{ html()->select('duration', ['1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5','6'=>'6','7'=>'7','8'=>'8','9'=>'9','10'=>'10','11'=>'11','12'=>'12'], old('duration', isset($data) ? (string) $data->duration : '1'))->class('form-control select2js')->attribute('required', 'required')->id('duration') }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.price') . ' <span class="text-danger">*</span>')->class('form-control-label') }}
                                {{ html()->number('price', old('price', isset($data) ? $data->price : null))->class('form-control')->attribute('min', 0)->attribute('step', 'any')->attribute('required', 'required')->placeholder(__('message.price')) }}
                            </div>

                            <div class="form-group col-md-4">
                                <label class="form-control-label d-block">{{ __('message.includes_follow_up') }}</label>
                                <div class="form-check form-switch mt-2">
                                    <input type="hidden" name="includes_follow_up" value="0">
                                    <input type="checkbox" class="form-check-input" name="includes_follow_up" id="includes_follow_up" value="1" {{ old('includes_follow_up', isset($data) ? $data->includes_follow_up : false) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="includes_follow_up">{{ __('message.with_follow_up') }}</label>
                                </div>
                            </div>

                            <div class="form-group col-md-4" id="follow-up-price-wrap">
                                {{ html()->label(__('message.follow_up_price'))->class('form-control-label') }}
                                {{ html()->number('follow_up_price', old('follow_up_price', isset($data) ? $data->follow_up_price : null))->class('form-control')->attribute('min', 0)->attribute('step', 'any')->placeholder(__('message.follow_up_price')) }}
                            </div>

                            <div class="form-group col-md-4">
                                <label class="form-control-label d-block">{{ __('message.can_edit_workout') }}</label>
                                <div class="form-check form-switch mt-2">
                                    <input type="hidden" name="can_edit_workout" value="0">
                                    <input type="checkbox" class="form-check-input" name="can_edit_workout" id="can_edit_workout" value="1" {{ old('can_edit_workout', isset($data) ? $data->can_edit_workout : false) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="can_edit_workout">{{ __('message.yes') }}</label>
                                </div>
                            </div>

                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.workout_programs_limit'))->class('form-control-label') }}
                                {{ html()->number('workout_programs_limit', old('workout_programs_limit', isset($data) ? $data->workout_programs_limit : null))->class('form-control')->attribute('min', 0)->placeholder(__('message.workout_programs_limit')) }}
                                <small class="text-muted">{{ __('message.package_limit_hint') }}</small>
                            </div>

                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.diet_programs_limit'))->class('form-control-label') }}
                                {{ html()->number('diet_programs_limit', old('diet_programs_limit', isset($data) ? $data->diet_programs_limit : null))->class('form-control')->attribute('min', 0)->placeholder(__('message.diet_programs_limit')) }}
                                <small class="text-muted">{{ __('message.package_limit_hint') }}</small>
                            </div>

                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.food_recognition_limit'))->class('form-control-label') }}
                                {{ html()->number('food_recognition_limit', old('food_recognition_limit', isset($data) ? $data->food_recognition_limit : null))->class('form-control')->attribute('min', 0)->placeholder(__('message.food_recognition_limit')) }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.status') . ' <span class="text-danger">*</span>', 'status')->class('form-control-label') }}
                                {{ html()->select('status', ['active' => __('message.active'), 'inactive' => __('message.inactive')], old('status', isset($data) ? $data->status : 'active'))->class('form-control select2js')->attribute('required', 'required') }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.package_visibility_users'))->class('form-control-label') }}
                                {{ html()->select('users[]', $users, $selectedUsers)->class('form-control select2js')->attribute('multiple', 'multiple') }}
                                <small class="text-muted">{{ __('message.package_visibility_hint') }}</small>
                            </div>

                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.image'))->class('form-control-label') }}
                                <div class="custom-file mb-1">
                                    <input type="file" name="package_image" class="custom-file-input" accept="image/*">
                                </div>
                                @if(isset($data))
                                    <img src="{{ getSingleMedia($data, 'package_image') }}" class="attachment-image mt-1" style="max-height: 80px">
                                @endif
                            </div>

                            <div class="form-group col-md-12">
                                {{ html()->label(__('message.description'))->class('form-control-label') }}
                                {{ html()->textarea('description', old('description', isset($data) ? $data->description : null))->class('form-control tinymce-description')->placeholder(__('message.description'))->rows(4) }}
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-primary">{{ __('message.save') }}</button>
                    </div>
                </div>
            </div>
        </div>

        {{ html()->form()->close() }}
    </div>
</x-app-layout>

@push('scripts')
<script>
    (function ($) {
        function toggleFollowUpPrice() {
            $('#follow-up-price-wrap').toggle(!$('#includes_follow_up').is(':checked'));
        }
        $('#includes_follow_up').on('change', toggleFollowUpPrice);
        toggleFollowUpPrice();
    })(jQuery);
</script>
@endpush
