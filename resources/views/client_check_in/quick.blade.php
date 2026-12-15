<x-app-layout>
@php
    $selectedTypes = $typeIds ?? [];
    $selectedCheckIns = $checkInIds ?? [];
@endphp
<div class="mb-3">
    <h4 class="mb-0">{{ __('message.client_check_ins') }}: {{ $pageTitle }}</h4>
</div>

@if($selectedClient && !empty($subscriptionExpired))
    <div class="alert alert-warning d-flex align-items-center gap-2 mb-3">
        <strong>{{ __('message.attention_needed') }}</strong>
        <span>{{ __('message.client_subscription_finished') }}</span>
    </div>
@endif

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('client-check-in.quick') }}" class="row g-2 align-items-end" id="quickViewFilterForm">
            <input type="hidden" name="go" value="1">
            <div class="col-md-3">
                <label class="form-label">{{ __('message.client') }}</label>
                <select name="user_id" id="quick_user_id" class="form-control select2js" required>
                    <option value="">{{ __('message.select_client') }}</option>
                    @foreach($clients as $id => $name)
                        <option value="{{ $id }}" @selected($selectedClient && (int) $selectedClient->id === (int) $id)>{{ $name }}</option>
                    @endforeach
                </select>
                @if($selectedClient)
                    <a href="{{ route('users.show', $selectedClient->id) }}" class="btn btn-sm btn-dark text-warning mt-2">{{ __('message.view_client') }}</a>
                @endif
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('message.types') }}</label>
                <select name="check_in_type_id[]" id="quick_type_ids" class="form-control select2js" multiple data-placeholder="{{ __('message.select_types') }}">
                    @foreach($types as $id => $name)
                        <option value="{{ $id }}" @selected(in_array((int) $id, $selectedTypes, true))>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('message.check_ins') }}</label>
                <select name="check_in_id[]" id="quick_check_in_ids" class="form-control select2js" multiple data-placeholder="{{ __('message.select_check_ins') }}">
                    @foreach($checkIns as $id => $name)
                        <option value="{{ $id }}" @selected(in_array((int) $id, $selectedCheckIns, true))>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark text-warning">{{ __('message.filter') }}</button>
                <a href="{{ route('client-check-in.quick') }}" class="btn btn-link">{{ __('message.reset') }}</a>
            </div>
        </form>
    </div>
</div>

@if($selectedClient)
    <div class="d-flex flex-wrap gap-2 mb-3">
        <button type="button" class="btn btn-dark text-warning" data-bs-toggle="modal" data-bs-target="#addMedicalCaseModal">+ {{ __('message.add_medical_case') }}</button>
        <button type="button" class="btn btn-dark text-warning" data-bs-toggle="modal" data-bs-target="#addClientInjureModal">+ {{ __('message.add_injure') }}</button>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white"><strong>{{ __('message.medical_case') }}</strong></div>
                <div class="card-body">
                    @forelse($medicalCases as $case)
                        <div class="border rounded-3 p-2 mb-2">
                            <div class="small text-muted">{{ optional($case->created_at)->format('Y-m-d H:i') }}</div>
                            <div>{{ \Illuminate\Support\Str::limit($case->note ?: strip_tags($case->doctor_note ?: '—'), 120) }}</div>
                        </div>
                    @empty
                        <div class="text-muted">{{ __('message.no_data_yet') }}</div>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white"><strong>{{ __('message.client_injuries') }}</strong></div>
                <div class="card-body">
                    @forelse($injuries as $inj)
                        <div class="border rounded-3 p-2 mb-2">
                            <div class="fw-semibold">{{ optional($inj->injure)->display_name ?: '—' }}</div>
                            <div class="small text-muted">{{ optional($inj->reassessment_date)->format('Y-m-d') ?: '—' }}</div>
                        </div>
                    @empty
                        <div class="text-muted">{{ __('message.no_data_yet') }}</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white"><strong>{{ __('message.check_ins') }}</strong></div>
        <div class="card-body">
            @if(!$rows || $rows->isEmpty())
                @include('client_check_in.partials.empty', ['mode' => 'oops'])
            @else
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('message.check_in') }}</th>
                                <th>{{ __('message.check_in_type') }}</th>
                                <th>{{ __('message.status') }}</th>
                                <th>{{ __('message.due_at') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $i => $row)
                                <tr>
                                    <td>{{ $rows->firstItem() + $i }}</td>
                                    <td>{{ optional($row->checkIn)->name ?: '—' }}</td>
                                    <td>{{ optional(optional($row->checkIn)->type)->display_name ?: '—' }}</td>
                                    <td>{{ __('message.cci_'.$row->status) }}</td>
                                    <td>{{ optional($row->due_at)->format('Y-m-d') ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $rows->links() }}
            @endif
        </div>
    </div>
@else
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @include('client_check_in.partials.empty', ['mode' => 'oops'])
        </div>
    </div>
@endif

{{-- Add Medical Case Modal --}}
<div class="modal fade" id="addMedicalCaseModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form method="POST" action="{{ route('client-medical-case.store') }}" class="modal-content">
            @csrf
            <input type="hidden" name="user_id" value="{{ optional($selectedClient)->id }}">
            <input type="hidden" name="redirect" value="quick">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('message.add_medical_case') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="added_to_whatsapp" value="1" id="added_to_whatsapp">
                    <label class="form-check-label" for="added_to_whatsapp">{{ __('message.added_to_whatsapp') }}</label>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('message.note') }}</label>
                    <input type="text" name="note" class="form-control" placeholder="{{ __('message.enter_note') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('message.doctor_note') }}</label>
                    <textarea name="doctor_note" class="form-control tinymce-doctor-note" rows="5" placeholder="{{ __('message.type_doctor_note') }}"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('message.reassessment_date') }}</label>
                    <input type="date" name="reassessment_date" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('message.drugs') }}</label>
                    <input type="text" name="drugs" class="form-control" placeholder="{{ __('message.enter_drugs') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('message.diseases') }}</label>
                    <select name="diseases[]" class="form-control select2js" multiple data-placeholder="{{ __('message.select_diseases') }}">
                        @foreach($diseaseOptions as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('message.medical_tests') }}</label>
                    <input type="text" name="medical_tests" class="form-control" placeholder="{{ __('message.enter_medical_tests') }}">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('message.close') }}</button>
                <button type="submit" class="btn btn-dark text-warning">{{ __('message.save') }}</button>
            </div>
        </form>
    </div>
</div>

{{-- Add Client Injure Modal --}}
<div class="modal fade" id="addClientInjureModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form method="POST" action="{{ route('client-injury.store') }}" class="modal-content">
            @csrf
            <input type="hidden" name="user_id" value="{{ optional($selectedClient)->id }}">
            <input type="hidden" name="redirect" value="quick">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('message.client_injuries') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">{{ __('message.injures') }}</label>
                    <select name="injure_id" class="form-control select2js" required>
                        <option value="">{{ __('message.select_injures') }}</option>
                        @foreach($injures as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('message.prevented_movements') }}</label>
                    <select name="prevented_movements[]" class="form-control select2js" multiple data-placeholder="{{ __('message.prevented_movements_hint') }}">
                        @foreach($movements as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('message.reassessment_date') }}</label>
                    <input type="date" name="reassessment_date" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('message.team_notes') }}</label>
                    <textarea name="team_notes" class="form-control" rows="3" placeholder="{{ __('message.type_team_note') }}"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('message.doctor_notes') }}</label>
                    <textarea name="doctor_notes" class="form-control tinymce-doctor-notes" rows="5" placeholder="{{ __('message.type_doctor_note') }}"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('message.close') }}</button>
                <button type="submit" class="btn btn-dark text-warning">{{ __('message.save_injure') }}</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    $(function () {
        $('#quick_type_ids, #quick_check_in_ids').select2({
            width: '100%',
            allowClear: true
        });
        $('#addMedicalCaseModal select[name="diseases[]"], #addClientInjureModal select[name="prevented_movements[]"]').select2({
            width: '100%',
            dropdownParent: $('.modal.show').length ? $('.modal.show') : $(document.body),
            allowClear: true
        });
        $('#addMedicalCaseModal, #addClientInjureModal').on('shown.bs.modal', function () {
            $(this).find('select.select2js').select2({
                width: '100%',
                dropdownParent: $(this),
                allowClear: true
            });
            if (typeof tinymceEditor === 'function') {
                tinymceEditor('.tinymce-doctor-note', ' ', 220);
                tinymceEditor('.tinymce-doctor-notes', ' ', 220);
            }
        });
    });
</script>
@endpush
</x-app-layout>
