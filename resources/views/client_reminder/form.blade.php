<x-app-layout :assets="$assets ?? []">
    <div>
        @php $id = $id ?? null; @endphp
        @if(isset($id))
            {{ html()->modelForm($data, 'PATCH', route('client-reminder.update', $id))->open() }}
        @else
            {{ html()->form('POST', route('client-reminder.store'))->open() }}
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">{{ $pageTitle }}</h4>
                        <a href="{{ route('client-reminder.index') }}" class="btn btn-sm btn-secondary">{{ __('message.close') }}</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-6 mb-3">
                                {{ html()->label(__('message.user').' <span class="text-danger">*</span>', 'user_id')->class('form-control-label') }}
                                {{ html()->select('user_id', $clients->prepend(__('message.select_name', ['select' => __('message.user')]), ''), old('user_id', isset($data) ? $data->user_id : ($selectedUserId ?? null)))
                                    ->class('form-control select2js')
                                    ->attribute('required', 'required') }}
                            </div>
                            <div class="form-group col-md-6 mb-3">
                                {{ html()->label(__('message.schedule_type').' <span class="text-danger">*</span>', 'schedule_type')->class('form-control-label') }}
                                {{ html()->select('schedule_type', [
                                        'follow_up' => __('message.schedule_follow_up'),
                                        'call' => __('message.schedule_call'),
                                        'meeting' => __('message.schedule_meeting'),
                                        'assessment' => __('message.schedule_assessment'),
                                        'other' => __('message.schedule_other'),
                                    ], old('schedule_type', isset($data) ? $data->schedule_type : 'follow_up'))
                                    ->class('form-control')
                                    ->attribute('required', 'required') }}
                            </div>
                            <div class="form-group col-md-6 mb-3">
                                {{ html()->label(__('message.reminder_type'), 'reminder_type_id')->class('form-control-label') }}
                                {{ html()->select('reminder_type_id', ($reminderTypes ?? collect())->prepend(__('message.select_name', ['select' => __('message.reminder_type')]), ''), old('reminder_type_id', isset($data) ? $data->reminder_type_id : null))
                                    ->class('form-control select2js') }}
                            </div>
                            <div class="form-group col-md-4 mb-3">
                                {{ html()->label(__('message.date').' <span class="text-danger">*</span>', 'reminder_date')->class('form-control-label') }}
                                {{ html()->date('reminder_date', old('reminder_date', isset($data) && $data->reminder_date ? $data->reminder_date->format('Y-m-d') : now()->toDateString()))
                                    ->class('form-control')
                                    ->attribute('required', 'required') }}
                            </div>
                            <div class="form-group col-md-4 mb-3">
                                {{ html()->label(__('message.time'), 'reminder_time')->class('form-control-label') }}
                                {{ html()->input('time', 'reminder_time', old('reminder_time', isset($data) && $data->reminder_time ? substr((string) $data->reminder_time, 0, 5) : null))
                                    ->class('form-control') }}
                            </div>
                            <div class="form-group col-md-4 mb-3">
                                {{ html()->label(__('message.repeat_every'), 'repeat_every')->class('form-control-label') }}
                                {{ html()->select('repeat_every', [
                                        'none' => __('message.repeat_none'),
                                        'daily' => __('message.repeat_daily'),
                                        'weekly' => __('message.repeat_weekly'),
                                        'monthly' => __('message.repeat_monthly'),
                                    ], old('repeat_every', isset($data) ? $data->repeat_every : 'none'))
                                    ->class('form-control') }}
                            </div>
                            <div class="form-group col-md-4 mb-3">
                                {{ html()->label(__('message.special_lists'), 'special_list')->class('form-control-label') }}
                                {{ html()->text('special_list', old('special_list', isset($data) ? $data->special_list : null))
                                    ->class('form-control')
                                    ->placeholder(__('message.special_lists')) }}
                            </div>
                            <div class="form-group col-md-4 mb-3">
                                {{ html()->label(__('message.status'), 'status')->class('form-control-label') }}
                                {{ html()->select('status', [
                                        'pending' => __('message.reminder_pending'),
                                        'done' => __('message.reminder_done'),
                                        'cancelled' => __('message.reminder_cancelled'),
                                    ], old('status', isset($data) ? $data->status : 'pending'))
                                    ->class('form-control') }}
                            </div>
                            <div class="form-group col-md-4 mb-3">
                                {{ html()->label(__('message.assign_to'), 'assigned_to')->class('form-control-label') }}
                                {{ html()->select('assigned_to', $staff->prepend(__('message.select_name', ['select' => __('message.assign_to')]), ''), old('assigned_to', isset($data) ? $data->assigned_to : auth()->id()))
                                    ->class('form-control select2js') }}
                            </div>
                            <div class="form-group col-md-12 mb-3">
                                {{ html()->label(__('message.note'), 'note')->class('form-control-label') }}
                                {{ html()->textarea('note', old('note', isset($data) ? $data->note : null))
                                    ->class('form-control')
                                    ->rows(3) }}
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('client-reminder.index') }}" class="btn btn-light">{{ __('message.close') }}</a>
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
