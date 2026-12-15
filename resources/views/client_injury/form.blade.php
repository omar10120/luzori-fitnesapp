<x-app-layout :assets="$assets ?? []">
    <div>
        @php $id = $id ?? null; @endphp
        @if(isset($id))
            {{ html()->modelForm($data, 'PATCH', route('client-injury.update', $id))->open() }}
        @else
            {{ html()->form('POST', route('client-injury.store'))->open() }}
        @endif
        @if(!empty($redirectProfile))
            <input type="hidden" name="redirect" value="profile">
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">{{ $pageTitle }}</h4>
                        <a href="{{ !empty($redirectProfile) && !empty($prefillUserId) ? route('users.show', [$prefillUserId, 'injuries']) : route('client-injury.index') }}" class="btn btn-sm btn-secondary">{{ __('message.close') }}</a>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            {{ html()->label(__('message.user').' <span class="text-danger">*</span>', 'user_id')->class('form-control-label') }}
                            {{ html()->select('user_id', $clients->prepend(__('message.select_name', ['select' => __('message.user')]), ''), old('user_id', isset($data) ? $data->user_id : ($prefillUserId ?? null)))
                                ->class('form-control select2js')
                                ->attribute('required', 'required') }}
                        </div>
                        <div class="form-group mb-3">
                            {{ html()->label(__('message.injures').' <span class="text-danger">*</span>', 'injure_id')->class('form-control-label') }}
                            {{ html()->select('injure_id', $injures->prepend(__('message.select_injures'), ''), old('injure_id', isset($data) ? $data->injure_id : null))
                                ->class('form-control select2js')
                                ->attribute('required', 'required') }}
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    {{ html()->label(__('message.reassessment_date'), 'reassessment_date')->class('form-control-label') }}
                                    {{ html()->date('reassessment_date', old('reassessment_date', isset($data) && $data->reassessment_date ? $data->reassessment_date->format('Y-m-d') : null))
                                        ->class('form-control') }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    {{ html()->label(__('message.reassessment_status'), 'reassessment_status')->class('form-control-label') }}
                                    {{ html()->select('reassessment_status', [
                                            '' => __('message.select_reassessment_status'),
                                            'pending' => __('message.reassessment_pending'),
                                            'done' => __('message.reassessment_done'),
                                            'overdue' => __('message.reassessment_overdue'),
                                        ], old('reassessment_status', isset($data) ? $data->reassessment_status : null))
                                        ->class('form-control') }}
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            {{ html()->label(__('message.notes'), 'notes')->class('form-control-label') }}
                            {{ html()->textarea('notes', old('notes', isset($data) ? $data->notes : null))
                                ->class('form-control')
                                ->rows(3) }}
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('client-injury.index') }}" class="btn btn-light">{{ __('message.close') }}</a>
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
