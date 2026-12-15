<div class="modal fade" id="clientNoteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('follow-up.note.store') }}" id="clientNoteForm">
                @csrf
                <input type="hidden" name="user_id" id="note_user_id">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('message.client_notes') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('message.contact_method') }}</label>
                            <select name="contact_method" class="form-control">
                                <option value="">{{ __('message.select_name', ['select' => __('message.contact_method')]) }}</option>
                                <option value="call">{{ __('message.contact_call') }}</option>
                                <option value="whatsapp">{{ __('message.contact_whatsapp') }}</option>
                                <option value="sms">{{ __('message.contact_sms') }}</option>
                                <option value="email">{{ __('message.contact_email') }}</option>
                                <option value="other">{{ __('message.contact_other') }}</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('message.contact_date') }}</label>
                            <input type="datetime-local" name="contact_date" class="form-control" value="{{ now()->format('Y-m-d\\TH:i') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('message.status') }}</label>
                            <select name="status" class="form-control">
                                <option value="">{{ __('message.select_name', ['select' => __('message.status')]) }}</option>
                                <option value="waiting">{{ __('message.follow_up_waiting') }}</option>
                                <option value="contacted" selected>{{ __('message.follow_up_contacted') }}</option>
                                <option value="done">{{ __('message.follow_up_done') }}</option>
                                <option value="cancelled">{{ __('message.follow_up_cancelled') }}</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('message.which_mobile') }}</label>
                            <select name="mobile_device" class="form-control">
                                <option value="">{{ __('message.select_name', ['select' => __('message.which_mobile')]) }}</option>
                                <option value="work">{{ __('message.mobile_work') }}</option>
                                <option value="personal">{{ __('message.mobile_personal') }}</option>
                                <option value="other">{{ __('message.contact_other') }}</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('message.min') }}</label>
                            <input type="number" min="0" name="minutes" class="form-control" placeholder="{{ __('message.enter_min') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('message.note') }}</label>
                            <textarea name="note" rows="4" class="form-control" placeholder="{{ __('message.enter_note') }}"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('message.close') }}</button>
                    <button type="submit" class="btn btn-dark text-warning">{{ __('message.save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="clientCallModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('follow-up.call.store') }}" id="clientCallForm">
                @csrf
                <input type="hidden" name="user_id" id="call_user_id">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('message.add_call') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('message.call_date') }}</label>
                            <input type="datetime-local" name="call_date" class="form-control" value="{{ now()->format('Y-m-d\\TH:i') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ __('message.min') }}</label>
                            <input type="number" min="0" name="minutes" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ __('message.sections') }}</label>
                            <input type="text" name="sections" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('message.note') }}</label>
                            <textarea name="note" rows="3" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('message.close') }}</button>
                    <button type="submit" class="btn btn-dark text-warning">{{ __('message.save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="clientCallsListModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('message.client_calls') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="clientCallsListBody">
                <div class="text-center text-muted py-4">{{ __('message.loading') }}...</div>
            </div>
            <div class="modal-footer">
                <a href="#" class="btn btn-dark text-warning" id="clientCallsDetailsLink">{{ __('message.client_details') }}</a>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('message.close') }}</button>
            </div>
        </div>
    </div>
</div>

<script>
$(function () {
    $(document).on('show.bs.modal', '#clientNoteModal', function (e) {
        var btn = $(e.relatedTarget);
        $('#note_user_id').val(btn.data('user-id'));
    });
    $(document).on('show.bs.modal', '#clientCallModal', function (e) {
        var btn = $(e.relatedTarget);
        $('#call_user_id').val(btn.data('user-id'));
    });
    $(document).on('click', '.copy-credentials', function () {
        var text = $(this).attr('data-credentials') || '';
        if (!text) return;
        if (navigator.clipboard) {
            navigator.clipboard.writeText(String(text));
        } else {
            var ta = document.createElement('textarea');
            ta.value = String(text);
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
        }
        alert("{{ __('message.copied') }}");
    });
    $(document).on('click', '.open-client-calls', function () {
        var userId = $(this).data('user-id');
        $('#clientCallsListBody').html('<div class="text-center text-muted py-4">{{ __('message.loading') }}</div>');
        $('#clientCallsDetailsLink').attr('href', '{{ url('admin/users') }}/' + userId);
        $('#clientCallsListModal').modal('show');
        $.get('{{ url('admin/follow-up') }}/' + userId + '/calls', function (res) {
            $('#clientCallsListBody').html(res.html || '');
        }).fail(function () {
            $('#clientCallsListBody').html('<div class="text-center text-danger py-4">{{ __('message.something_wrong') }}</div>');
        });
    });
});
</script>
