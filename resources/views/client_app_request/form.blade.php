<x-app-layout :assets="$assets ?? []">
@php
    $id = $id ?? null;
    $type = old('request_type', $data->request_type ?? ($defaultType ?? 'workout'));
@endphp
@if(isset($id))
    {{ html()->modelForm($data, 'PATCH', route('client-app-request.update', $id))->open() }}
@else
    {{ html()->form('POST', route('client-app-request.store'))->open() }}
@endif
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h4 class="card-title mb-0">{{ $pageTitle }}</h4>
                <a href="{{ route('client-app-request.index', ['request_type' => $type]) }}" class="btn btn-sm btn-secondary">{{ __('message.close') }}</a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        {{ html()->label(__('message.user').' <span class="text-danger">*</span>', 'user_id')->class('form-control-label') }}
                        {{ html()->select('user_id', $clients->prepend(__('message.select_name', ['select' => __('message.user')]), ''), old('user_id', $data->user_id ?? null))
                            ->class('form-control select2js')
                            ->attribute('required', 'required') }}
                    </div>
                    <div class="col-md-6">
                        {{ html()->label(__('message.request_type').' <span class="text-danger">*</span>', 'request_type')->class('form-control-label') }}
                        {{ html()->select('request_type', [
                                'workout' => __('message.request_type_workout'),
                                'diet' => __('message.request_type_diet'),
                            ], $type)->class('form-control')->id('car_request_type')->attribute('required', 'required') }}
                    </div>
                    <div class="col-md-6 car-workout-fields">
                        {{ html()->label(__('message.exercise'), 'exercise_name')->class('form-control-label') }}
                        {{ html()->text('exercise_name', old('exercise_name', $data->exercise_name ?? null))->class('form-control') }}
                    </div>
                    <div class="col-md-6 car-workout-fields">
                        {{ html()->label(__('message.workout'), 'workout_ref')->class('form-control-label') }}
                        {{ html()->text('workout_ref', old('workout_ref', $data->workout_ref ?? null))->class('form-control') }}
                    </div>
                    <div class="col-md-6 car-diet-fields">
                        {{ html()->label(__('message.meal'), 'meal_name')->class('form-control-label') }}
                        {{ html()->text('meal_name', old('meal_name', $data->meal_name ?? null))->class('form-control') }}
                    </div>
                    <div class="col-md-6">
                        {{ html()->label(__('message.status'), 'status')->class('form-control-label') }}
                        {{ html()->select('status', [
                                'pending' => __('message.reminder_pending'),
                                'approved' => __('message.approved'),
                                'rejected' => __('message.rejected'),
                                'done' => __('message.reminder_done'),
                            ], old('status', $data->status ?? 'pending'))->class('form-control') }}
                    </div>
                    <div class="col-12">
                        {{ html()->label(__('message.reason'), 'reason')->class('form-control-label') }}
                        {{ html()->textarea('reason', old('reason', $data->reason ?? null))->class('form-control')->rows(3) }}
                    </div>
                    <div class="col-12">
                        {{ html()->label(__('message.note'), 'note')->class('form-control-label') }}
                        {{ html()->textarea('note', old('note', $data->note ?? null))->class('form-control')->rows(2) }}
                    </div>
                </div>
                <div class="text-end mt-3">
                    <a href="{{ route('client-app-request.index', ['request_type' => $type]) }}" class="btn btn-light">{{ __('message.cancel') }}</a>
                    {{ html()->submit(__('message.save'))->class('btn btn-dark text-warning') }}
                </div>
            </div>
        </div>
    </div>
</div>
{{ html()->form()->close() }}
<script>
function toggleCarFields() {
    var type = $('#car_request_type').val();
    $('.car-workout-fields').toggle(type === 'workout');
    $('.car-diet-fields').toggle(type === 'diet');
}
$('#car_request_type').on('change', toggleCarFields);
toggleCarFields();
</script>
</x-app-layout>
