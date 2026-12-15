<x-app-layout>
@php
    $fcView = match($viewType ?? 'week') {
        'day' => 'timeGridDay',
        'month' => 'dayGridMonth',
        default => 'timeGridWeek',
    };
@endphp
<style>
    .appt-toolbar { gap: .75rem; }
    .appt-date-nav { display:flex; align-items:center; gap:.75rem; }
    .appt-date-nav .appt-date { font-weight:700; font-size:1.1rem; }
    .appt-date-nav .appt-today { font-size:.75rem; letter-spacing:.08em; color:#6b7280; text-transform:uppercase; }
    .appt-filters .form-control { border-radius: 12px; min-height: 42px; }
    #appointmentCalendar { min-height: 70vh; background:#fff; border-radius: 12px; }
    #appointmentCalendar .fc-header-toolbar { display:none; }
    #appointmentCalendar .fc-timeGrid-view .fc-day-header.fc-today,
    #appointmentCalendar .fc-day-header.fc-today { background: transparent; }
    #appointmentCalendar .fc-today { background: rgba(0,0,0,.03); }
    #appointmentCalendar .fc-event { border-radius: 6px; border-width: 1px; padding: 2px 4px; cursor: pointer; }
    #appointmentCalendar .fc-axis { font-size: .8rem; color:#6b7280; }
</style>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center appt-toolbar mb-3">
                    <div class="appt-date-nav">
                        <button type="button" class="btn btn-light btn-sm" id="apptPrev">&lsaquo;</button>
                        <div>
                            <div class="appt-date" id="apptDateLabel">{{ $date }}</div>
                            <div class="appt-today" id="apptTodayLabel">{{ __('message.today') }}</div>
                        </div>
                        <button type="button" class="btn btn-light btn-sm" id="apptNext">&rsaquo;</button>
                        <button type="button" class="btn btn-outline-dark btn-sm" id="apptGoToday">{{ __('message.today') }}</button>
                    </div>
                    <button type="button" class="btn btn-dark text-warning btn-sm" data-bs-toggle="modal" data-bs-target="#appointmentModal" id="btnNewAppointment">+ {{ __('message.create') }}</button>
                </div>

                <div class="row g-2 appt-filters mb-3">
                    <div class="col-md-3">
                        <input type="text" id="filter_q" class="form-control" placeholder="{{ __('message.enter_client_code_or_phone') }}" value="{{ request('q') }}">
                    </div>
                    <div class="col-md-2">
                        <select id="filter_type" class="form-control">
                            <option value="week" @selected(($viewType ?? 'week') === 'week')>{{ __('message.view_week') }}</option>
                            <option value="day" @selected(($viewType ?? '') === 'day')>{{ __('message.view_day') }}</option>
                            <option value="month" @selected(($viewType ?? '') === 'month')>{{ __('message.view_month') }}</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="filter_branch_id" class="form-control">
                            @foreach($branches as $id => $name)
                                <option value="{{ $id }}" @selected((int) request('branch_id', $branches->keys()->first()) === (int) $id)>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="filter_client_group_id" class="form-control">
                            <option value="">{{ __('message.groups') }}</option>
                            @foreach($groups as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select id="filter_staff_id" class="form-control">
                            <option value="">{{ __('message.doctor') }}</option>
                            @foreach($doctors as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div id="appointmentCalendar"></div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form class="modal-content" id="appointmentForm">
            @csrf
            <input type="hidden" name="id" id="appt_id">
            <div class="modal-header">
                <h5 class="modal-title" id="appointmentModalTitle">{{ __('message.add_form_title', ['form' => __('message.appointment')]) }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('message.user') }}</label>
                        <select name="user_id" id="appt_user_id" class="form-control select2js" data-placeholder="{{ __('message.select_name', ['select' => __('message.user')]) }}">
                            <option value=""></option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('message.title') }}</label>
                        <input type="text" name="title" id="appt_title" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('message.starts_at') }} *</label>
                        <input type="datetime-local" name="starts_at" id="appt_starts_at" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('message.ends_at') }}</label>
                        <input type="datetime-local" name="ends_at" id="appt_ends_at" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('message.doctor') }}</label>
                        <select name="staff_id" id="appt_staff_id" class="form-control">
                            <option value="">{{ __('message.select_name', ['select' => __('message.doctor')]) }}</option>
                            @foreach($doctors as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('message.branch') }}</label>
                        <select name="branch_id" id="appt_branch_id" class="form-control">
                            <option value="">{{ __('message.select_name', ['select' => __('message.branch')]) }}</option>
                            @foreach($branches as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('message.status') }}</label>
                        <select name="status" id="appt_status" class="form-control">
                            <option value="scheduled">{{ __('message.appt_scheduled') }}</option>
                            <option value="completed">{{ __('message.appt_completed') }}</option>
                            <option value="cancelled">{{ __('message.appt_cancelled') }}</option>
                            <option value="no_show">{{ __('message.appt_no_show') }}</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">{{ __('message.note') }}</label>
                        <textarea name="note" id="appt_note" class="form-control" rows="3"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-outline-danger d-none" id="apptDeleteBtn">{{ __('message.delete') }}</button>
                <div class="ms-auto">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('message.close') }}</button>
                    <button type="submit" class="btn btn-dark text-warning">{{ __('message.save') }}</button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
(function () {
    var calendarEl = document.getElementById('appointmentCalendar');
    if (!calendarEl || typeof FullCalendar === 'undefined') return;

    var eventsUrl = @json(route('appointment.events'));
    var storeUrl = @json(route('appointment.store'));
    var updateUrlBase = @json(url('admin/appointment'));
    var searchUrl = @json(route('user.search'));
    var csrf = @json(csrf_token());
    var initialDate = @json($date);
    var initialView = @json($fcView);

    function filters() {
        return {
            q: $('#filter_q').val() || '',
            branch_id: $('#filter_branch_id').val() || '',
            client_group_id: $('#filter_client_group_id').val() || '',
            staff_id: $('#filter_staff_id').val() || ''
        };
    }

    function toLocalInput(date) {
        if (!date) return '';
        var d = new Date(date);
        var pad = function (n) { return String(n).padStart(2, '0'); };
        return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes());
    }

    function resetForm() {
        $('#appointmentForm')[0].reset();
        $('#appt_id').val('');
        $('#appt_user_id').val(null).trigger('change');
        $('#apptDeleteBtn').addClass('d-none');
        $('#appointmentModalTitle').text(@json(__('message.add_form_title', ['form' => __('message.appointment')])));
        $('#appt_branch_id').val($('#filter_branch_id').val() || '');
        $('#appt_staff_id').val($('#filter_staff_id').val() || '');
        $('#appt_status').val('scheduled');
    }

    function openCreate(start, end) {
        resetForm();
        $('#appt_starts_at').val(toLocalInput(start || new Date()));
        if (end) $('#appt_ends_at').val(toLocalInput(end));
        $('#appointmentModal').modal('show');
    }

    function openEdit(event) {
        resetForm();
        $('#appt_id').val(event.id);
        $('#appt_title').val(event.title || '');
        $('#appt_starts_at').val(toLocalInput(event.start));
        $('#appt_ends_at').val(toLocalInput(event.end));
        $('#appt_status').val((event.extendedProps && event.extendedProps.status) || 'scheduled');
        $('#appt_note').val((event.extendedProps && event.extendedProps.note) || '');
        $('#appt_staff_id').val((event.extendedProps && event.extendedProps.staff_id) || '');
        $('#appt_branch_id').val((event.extendedProps && event.extendedProps.branch_id) || '');
        if (event.extendedProps && event.extendedProps.user_id) {
            var opt = new Option(event.extendedProps.client || ('#' + event.extendedProps.user_id), event.extendedProps.user_id, true, true);
            $('#appt_user_id').append(opt).trigger('change');
        }
        $('#apptDeleteBtn').removeClass('d-none');
        $('#appointmentModalTitle').text(@json(__('message.update_form_title', ['form' => __('message.appointment')])));
        $('#appointmentModal').modal('show');
    }

    var calendar = new FullCalendar.Calendar(calendarEl, {
        plugins: ['timeGrid', 'dayGrid', 'interaction'],
        defaultView: initialView,
        defaultDate: initialDate,
        firstDay: 6,
        height: 'auto',
        allDaySlot: false,
        slotDuration: '00:30:00',
        slotLabelInterval: '00:30:00',
        nowIndicator: true,
        selectable: true,
        editable: true,
        eventLimit: true,
        header: { left: '', center: '', right: '' },
        events: function (info, success, failure) {
            $.ajax({
                url: eventsUrl,
                data: Object.assign(filters(), { start: info.startStr, end: info.endStr }),
                success: success,
                error: failure
            });
        },
        datesRender: function (info) {
            var d = info.view.currentStart;
            var y = d.getFullYear();
            var m = String(d.getMonth() + 1).padStart(2, '0');
            var day = String(d.getDate()).padStart(2, '0');
            $('#apptDateLabel').text(y + '-' + m + '-' + day);
            var today = new Date();
            var same = d.toDateString() === today.toDateString() || (info.view.type.indexOf('Week') > -1 && today >= info.view.activeStart && today < info.view.activeEnd);
            $('#apptTodayLabel').toggle(!!same);
        },
        dateClick: function (info) {
            var end = new Date(info.date.getTime() + 30 * 60000);
            openCreate(info.date, end);
        },
        select: function (info) {
            openCreate(info.start, info.end);
        },
        eventClick: function (info) {
            openEdit(info.event);
        },
        eventDrop: function (info) {
            persistMove(info.event, info.revert);
        },
        eventResize: function (info) {
            persistMove(info.event, info.revert);
        }
    });
    calendar.render();

    function persistMove(event, revert) {
        $.ajax({
            url: updateUrlBase + '/' + event.id,
            method: 'POST',
            data: {
                _token: csrf,
                _method: 'PUT',
                starts_at: toLocalInput(event.start),
                ends_at: toLocalInput(event.end),
                title: event.title,
                user_id: event.extendedProps.user_id || '',
                staff_id: event.extendedProps.staff_id || '',
                branch_id: event.extendedProps.branch_id || '',
                status: event.extendedProps.status || 'scheduled',
                note: event.extendedProps.note || ''
            },
            error: function () { if (typeof revert === 'function') revert(); }
        });
    }

    $('#apptPrev').on('click', function () { calendar.prev(); });
    $('#apptNext').on('click', function () { calendar.next(); });
    $('#apptGoToday').on('click', function () { calendar.today(); });

    $('#filter_type').on('change', function () {
        var map = { week: 'timeGridWeek', day: 'timeGridDay', month: 'dayGridMonth' };
        calendar.changeView(map[$(this).val()] || 'timeGridWeek');
    });

    $('#filter_q, #filter_branch_id, #filter_client_group_id, #filter_staff_id').on('change keyup', function () {
        clearTimeout(window._apptFilterTimer);
        window._apptFilterTimer = setTimeout(function () { calendar.refetchEvents(); }, 250);
    });

    $('#btnNewAppointment').on('click', function () { resetForm(); openCreate(new Date(), new Date(Date.now() + 30 * 60000)); });

    if ($.fn.select2) {
        $('#appt_user_id').select2({
            width: '100%',
            dropdownParent: $('#appointmentModal'),
            ajax: {
                url: searchUrl,
                dataType: 'json',
                delay: 250,
                data: function (params) { return { q: params.term }; },
                processResults: function (data) {
                    var results = (data.results || []).map(function (r) {
                        return { id: r.id, text: r.name + (r.email ? ' (' + r.email + ')' : '') };
                    });
                    return { results: results };
                }
            }
        });
    }

    $('#appointmentForm').on('submit', function (e) {
        e.preventDefault();
        var id = $('#appt_id').val();
        var payload = $(this).serializeArray();
        payload.push({ name: '_token', value: csrf });
        if (id) payload.push({ name: '_method', value: 'PUT' });
        $.ajax({
            url: id ? (updateUrlBase + '/' + id) : storeUrl,
            method: 'POST',
            data: payload,
            success: function () {
                $('#appointmentModal').modal('hide');
                calendar.refetchEvents();
            },
            error: function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : @json(__('message.something_wrong'));
                alert(msg);
            }
        });
    });

    $('#apptDeleteBtn').on('click', function () {
        var id = $('#appt_id').val();
        if (!id || !confirm(@json(__('message.delete_msg')))) return;
        $.ajax({
            url: updateUrlBase + '/' + id,
            method: 'POST',
            data: { _token: csrf, _method: 'DELETE' },
            success: function () {
                $('#appointmentModal').modal('hide');
                calendar.refetchEvents();
            }
        });
    });
})();
</script>
@endpush
</x-app-layout>
