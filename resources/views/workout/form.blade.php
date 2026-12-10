@php
    $id = $id ?? null;
    $daysData = $daysData ?? [['name' => __('message.day').' 1', 'weekday' => '', 'is_rest' => 0, 'exercises' => []]];
    $isGlobal = isset($data) && ($data->visibility ?? '') === 'public' && empty($data->user_id);
    $selectedUser = null;
    $uid = old('user_id');
    if ($uid === null) {
        if ($isGlobal) {
            $uid = 'global';
        } elseif (!empty($prefillUserId ?? null)) {
            $uid = $prefillUserId;
        } elseif (isset($data) && $data->user_id) {
            $uid = $data->user_id;
        }
    }
    if ($uid && $uid !== 'global') {
        $selectedUser = \App\Models\User::find($uid);
    }
    $clientOptions = ['global' => __('message.global')];
    if ($selectedUser) {
        $clientOptions[$selectedUser->id] = '#'.$selectedUser->id.' - '.$selectedUser->display_name;
    }
    $weekdays = [
        '' => __('message.select_name', ['select' => __('message.weekday')]),
        'sunday' => __('message.sunday'),
        'monday' => __('message.monday'),
        'tuesday' => __('message.tuesday'),
        'wednesday' => __('message.wednesday'),
        'thursday' => __('message.thursday'),
        'friday' => __('message.friday'),
        'saturday' => __('message.saturday'),
    ];
@endphp

@push('styles')
<style>
    .day-card { border: 1px solid #e8e8e8; border-radius: 12px; padding: 1rem; margin-bottom: 1rem; background: #fff; }
    .day-dropzone { border: 2px dashed #ccc; border-radius: 10px; padding: 1rem; text-align: center; color: #777; margin: .75rem 0; transition: .2s; }
    .day-dropzone.is-dragover { border-color: var(--bs-primary,#0d6efd); background: rgba(13,110,253,.06); }
    .ex-item { border: 1px solid #eee; border-radius: 10px; padding: .75rem; margin-bottom: .65rem; background: #fafafa; }
    .ex-item-head { display: flex; gap: .75rem; align-items: center; margin-bottom: .5rem; }
    .ex-item-head img { width: 56px; height: 56px; object-fit: cover; border-radius: 8px; background: #ddd; }
    .ex-item-head .meta { flex: 1; min-width: 0; }
    .ex-sets-table { width: 100%; }
    .ex-sets-table th, .ex-sets-table td { padding: .25rem; vertical-align: middle; }
    .ex-drawer-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 1040; opacity: 0; visibility: hidden; transition: .25s; }
    .ex-drawer-overlay.open { opacity: 1; visibility: visible; }
    .ex-drawer { position: fixed; top: 0; inset-inline-end: 0; width: min(420px,94vw); height: 100vh; background: #fff; z-index: 1050; box-shadow: -8px 0 24px rgba(0,0,0,.12); transform: translateX(110%); transition: transform .3s ease; display: flex; flex-direction: column; }
    [dir="rtl"] .ex-drawer { transform: translateX(-110%); box-shadow: 8px 0 24px rgba(0,0,0,.12); }
    .ex-drawer.open { transform: translateX(0) !important; }
    .ex-drawer-header { padding: 1rem 1.25rem; border-bottom: 1px solid #eee; display: flex; align-items: center; justify-content: space-between; }
    .ex-drawer-body { padding: 1rem; overflow-y: auto; flex: 1; }
    .ex-drawer-item { display: flex; flex-direction: column; gap: .5rem; padding: .75rem; border: 1px solid #eee; border-radius: 12px; margin-bottom: .85rem; cursor: grab; background: #fff; user-select: none; }
    .ex-drawer-item img { width: 100%; aspect-ratio: 16/9; object-fit: cover; border-radius: 10px; background: #eee; pointer-events: none; }
    .ex-drawer-item .name { font-weight: 700; margin: 0; }
    body.ex-dragging .ex-drawer-overlay { pointer-events: none; background: rgba(0,0,0,.15); }
    body.ex-dragging .day-dropzone { border-color: var(--bs-primary,#0d6efd); outline: 2px solid rgba(13,110,253,.3); position: relative; z-index: 1060; }
</style>
@endpush

@push('scripts')
    <script>
(function ($) {
    var daysState = @json($daysData);
    var activeDayIndex = null;
    var draggedExercise = null;
    var exercisesLoaded = false;
    var exercisesCache = {};
    var listUrl = @json(route('workout.exercise.gallery.json'));
    var weekdays = @json($weekdays);
    var labels = {
        day: @json(__('message.day')),
        openGallery: @json(__('message.open_exercise_gallery')),
        dropHere: @json(__('message.drop_exercise_here')),
        removeDay: @json(__('message.remove_day')),
        removeExercise: @json(__('message.remove_exercise')),
        restDay: @json(__('message.rest_day')),
        weekday: @json(__('message.weekday')),
        reps: @json(__('message.reps')),
        time: @json(__('message.time')),
        weight: @json(__('message.weight')),
        rest: @json(__('message.rest')),
        duration: @json(__('message.duration')),
        addSet: @json(__('message.add_set')),
        noExercises: @json(__('message.no_exercises_yet')),
        sets: @json(__('message.sets'))
    };

    function weekdayOptions(selected) {
        var html = '';
        Object.keys(weekdays).forEach(function (key) {
            html += '<option value="'+key+'"'+(selected === key ? ' selected' : '')+'>'+weekdays[key]+'</option>';
        });
        return html;
    }

    function syncHidden() {
        var html = '';
        daysState.forEach(function (day, di) {
            html += '<input type="hidden" name="days['+di+'][name]" value="'+$('<div>').text(day.name || '').html()+'">';
            html += '<input type="hidden" name="days['+di+'][weekday]" value="'+$('<div>').text(day.weekday || '').html()+'">';
            html += '<input type="hidden" name="days['+di+'][is_rest]" value="'+(day.is_rest ? 1 : 0)+'">';
            (day.exercises || []).forEach(function (ex, ei) {
                html += '<input type="hidden" name="days['+di+'][exercises]['+ei+'][video_gallery_id]" value="'+(ex.video_gallery_id || '')+'">';
                html += '<input type="hidden" name="days['+di+'][exercises]['+ei+'][exercise_id]" value="'+(ex.exercise_id || '')+'">';
                html += '<input type="hidden" name="days['+di+'][exercises]['+ei+'][duration]" value="'+(ex.duration || '')+'">';
                (ex.sets || []).forEach(function (set, si) {
                    html += '<input type="hidden" name="days['+di+'][exercises]['+ei+'][sets]['+si+'][reps]" value="'+(set.reps ?? '')+'">';
                    html += '<input type="hidden" name="days['+di+'][exercises]['+ei+'][sets]['+si+'][time]" value="'+(set.time ?? '')+'">';
                    html += '<input type="hidden" name="days['+di+'][exercises]['+ei+'][sets]['+si+'][weight]" value="'+(set.weight ?? '')+'">';
                    html += '<input type="hidden" name="days['+di+'][exercises]['+ei+'][sets]['+si+'][rest]" value="'+(set.rest ?? '')+'">';
                });
            });
        });
        $('#days_hidden').html(html);
    }

    function renderSetsEditor(di, ei, ex) {
        if ((ex.type || 'sets') === 'duration') {
            return '<div class="row"><div class="col-md-4"><label class="small">'+labels.duration+'</label>'+
                '<input type="text" class="form-control form-control-sm ex-duration" data-day="'+di+'" data-ex="'+ei+'" value="'+(ex.duration || '')+'" placeholder="00:01:00"></div></div>';
        }
        var based = ex.based || 'reps';
        var html = '<table class="ex-sets-table"><thead><tr><th>#</th>';
        if (based === 'time') html += '<th>'+labels.time+'(s)</th>';
        else html += '<th>'+labels.reps+'</th>';
        html += '<th>'+labels.weight+'</th><th>'+labels.rest+'(s)</th><th></th></tr></thead><tbody>';
        (ex.sets || []).forEach(function (set, si) {
            html += '<tr data-day="'+di+'" data-ex="'+ei+'" data-set="'+si+'"><td>'+(si+1)+'</td>';
            if (based === 'time') {
                html += '<td><input type="number" min="0" class="form-control form-control-sm set-time" value="'+(set.time ?? '')+'"></td>';
            } else {
                html += '<td><input type="number" min="0" class="form-control form-control-sm set-reps" value="'+(set.reps ?? '')+'"></td>';
            }
            html += '<td><input type="number" min="0" step="0.01" class="form-control form-control-sm set-weight" value="'+(set.weight ?? '')+'"></td>';
            html += '<td><input type="number" min="0" class="form-control form-control-sm set-rest" value="'+(set.rest ?? '')+'"></td>';
            html += '<td><button type="button" class="btn btn-sm btn-outline-danger remove-set">&times;</button></td></tr>';
        });
        html += '</tbody></table>';
        html += '<button type="button" class="btn btn-sm btn-outline-primary mt-2 add-set" data-day="'+di+'" data-ex="'+ei+'">'+labels.addSet+'</button>';
        return html;
    }

    function renderDays() {
        var html = '';
        daysState.forEach(function (day, di) {
            html += '<div class="day-card" data-day-index="'+di+'">';
            html += '<div class="row g-2 align-items-end mb-2">';
            html += '<div class="col-md-4"><label class="small">'+labels.day+'</label><input type="text" class="form-control day-name" value="'+$('<div>').text(day.name||'').html()+'"></div>';
            html += '<div class="col-md-3"><label class="small">'+labels.weekday+'</label><select class="form-control day-weekday">'+weekdayOptions(day.weekday || '')+'</select></div>';
            html += '<div class="col-md-2"><div class="form-check mt-4"><input type="checkbox" class="form-check-input day-rest" id="rest_'+di+'" '+(day.is_rest ? 'checked' : '')+'><label class="form-check-label" for="rest_'+di+'">'+labels.restDay+'</label></div></div>';
            html += '<div class="col-md-3 text-end">';
            if (!day.is_rest) html += '<button type="button" class="btn btn-sm btn-outline-primary open-ex-drawer" data-day="'+di+'">'+labels.openGallery+'</button> ';
            if (daysState.length > 1) html += '<button type="button" class="btn btn-sm btn-outline-danger remove-day" data-day="'+di+'">'+labels.removeDay+'</button>';
            html += '</div></div>';

            if (!day.is_rest) {
                html += '<div class="day-dropzone" data-day="'+di+'">'+labels.dropHere+'</div>';
                html += '<div class="day-exercises">';
                (day.exercises || []).forEach(function (ex, ei) {
                    html += '<div class="ex-item" data-day="'+di+'" data-ex="'+ei+'">';
                    html += '<div class="ex-item-head"><img src="'+(ex.image_url || '{{ asset('images/file.png') }}')+'" alt="">';
                    html += '<div class="meta"><strong>'+$('<div>').text(ex.title||'').html()+'</strong><div class="small text-muted">'+(ex.type||'sets')+(ex.based ? ' / '+ex.based : '')+'</div></div>';
                    html += '<button type="button" class="btn btn-sm btn-danger remove-exercise">'+labels.removeExercise+'</button></div>';
                    html += renderSetsEditor(di, ei, ex);
                    html += '</div>';
                });
                html += '</div>';
            }
            html += '</div>';
        });
        $('#days_container').html(html);
        syncHidden();
    }

    function addExerciseToDay(dayIndex, exercise) {
        if (dayIndex === null || dayIndex === undefined || !daysState[dayIndex] || daysState[dayIndex].is_rest) return;
        daysState[dayIndex].exercises = daysState[dayIndex].exercises || [];
        daysState[dayIndex].exercises.push({
            video_gallery_id: exercise.id,
            exercise_id: exercise.source_exercise_id || null,
            title: exercise.title,
            type: exercise.type || 'sets',
            based: exercise.based || 'reps',
            image_url: exercise.image_url,
            sets: JSON.parse(JSON.stringify(exercise.sets || [{reps:null,time:null,weight:null,rest:null}])),
            duration: exercise.duration || ''
        });
        renderDays();
    }

    function openDrawer(dayIndex) {
        activeDayIndex = dayIndex;
        $('#ex_drawer_overlay, #ex_drawer').addClass('open');
        if (!exercisesLoaded) loadExercises();
    }
    function closeDrawer() {
        $('#ex_drawer_overlay, #ex_drawer').removeClass('open');
        activeDayIndex = null;
    }

    function loadExercises() {
        var $list = $('#ex_drawer_list');
        $list.html('<div class="text-center text-muted py-4">...</div>');
        $.getJSON(listUrl).done(function (res) {
            exercisesLoaded = true;
            var items = (res && res.data) ? res.data : [];
            if (!items.length) {
                $list.html('<div class="text-center text-muted py-4">'+labels.noExercises+'</div>');
                return;
            }
            var html = '';
            items.forEach(function (ex) {
                exercisesCache[ex.id] = ex;
                html += '<div class="ex-drawer-item" draggable="true" data-id="'+ex.id+'">';
                html += '<img src="'+(ex.image_url || '{{ asset('images/file.png') }}')+'" alt="" draggable="false">';
                html += '<p class="name">'+$('<div>').text(ex.title||'').html()+'</p>';
                html += '<div class="small text-muted">'+(ex.type||'sets')+(ex.based ? ' / '+ex.based : '')+'</div></div>';
            });
            $list.html(html);
        });
    }

    function togglePriceField() {
        if ($('#user_id').val() === 'global') {
            $('.audience-global').removeClass('d-none');
            $('#price').prop('disabled', false);
                                } else {
            $('.audience-global').addClass('d-none');
            $('#price').prop('disabled', true);
        }
    }

    function initClientSelect() {
        var $select = $('#user_id');
        if (!$select.length) return;
        if ($select.hasClass('select2-hidden-accessible')) {
            $select.select2('destroy');
        }
        $select.removeClass('select2js');
        $select.select2({
            width: '100%',
            allowClear: false,
            placeholder: @json(__('message.select_name', ['select' => __('message.user')])),
            ajax: {
                url: @json(route('ajax-list', ['type' => 'user'])),
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return { q: params.term || '' };
                },
                processResults: function (data, params) {
                    var term = (params.term || '').toLowerCase();
                    var results = data.results || [];
                    var globalLabel = @json(__('message.global'));
                    var showGlobal = !term || globalLabel.toLowerCase().indexOf(term) !== -1 || 'global'.indexOf(term) !== -1;
                    if (showGlobal) {
                        results = [{ id: 'global', text: globalLabel }].concat(results);
                    }
                    return { results: results };
                },
                cache: true
            }
        });
        $select.off('change.priceToggle').on('change.priceToggle', togglePriceField);
        togglePriceField();
    }

    $(document).ready(function () {
        renderDays();
        initClientSelect();

        $('#add_day_btn').on('click', function () {
            daysState.push({ name: labels.day + ' ' + (daysState.length + 1), weekday: '', is_rest: 0, exercises: [] });
            renderDays();
        });

        $(document).on('input', '.day-name', function () {
            var di = $(this).closest('.day-card').data('day-index');
            daysState[di].name = $(this).val();
            syncHidden();
        });
        $(document).on('change', '.day-weekday', function () {
            var di = $(this).closest('.day-card').data('day-index');
            daysState[di].weekday = $(this).val();
            syncHidden();
        });
        $(document).on('change', '.day-rest', function () {
            var di = $(this).closest('.day-card').data('day-index');
            daysState[di].is_rest = $(this).is(':checked') ? 1 : 0;
            if (daysState[di].is_rest) daysState[di].exercises = [];
            renderDays();
        });
        $(document).on('click', '.remove-day', function () {
            if (daysState.length <= 1) return;
            daysState.splice($(this).data('day'), 1);
            renderDays();
        });
        $(document).on('click', '.open-ex-drawer', function (e) {
            e.preventDefault();
            openDrawer($(this).data('day'));
        });
        $(document).on('click', '.day-dropzone', function () {
            openDrawer($(this).data('day'));
        });
        $(document).on('click', '.remove-exercise', function () {
            var $item = $(this).closest('.ex-item');
            daysState[$item.data('day')].exercises.splice($item.data('ex'), 1);
            renderDays();
        });
        $(document).on('click', '.add-set', function () {
            var di = $(this).data('day'), ei = $(this).data('ex');
            daysState[di].exercises[ei].sets = daysState[di].exercises[ei].sets || [];
            daysState[di].exercises[ei].sets.push({reps:null,time:null,weight:null,rest:null});
            renderDays();
        });
        $(document).on('click', '.remove-set', function () {
            var $tr = $(this).closest('tr');
            var di = $tr.data('day'), ei = $tr.data('ex'), si = $tr.data('set');
            if ((daysState[di].exercises[ei].sets || []).length <= 1) return;
            daysState[di].exercises[ei].sets.splice(si, 1);
            renderDays();
        });
        $(document).on('input', '.set-reps,.set-time,.set-weight,.set-rest,.ex-duration', function () {
            var $el = $(this);
            if ($el.hasClass('ex-duration')) {
                daysState[$el.data('day')].exercises[$el.data('ex')].duration = $el.val();
            } else {
                var $tr = $el.closest('tr');
                var set = daysState[$tr.data('day')].exercises[$tr.data('ex')].sets[$tr.data('set')];
                if ($el.hasClass('set-reps')) set.reps = $el.val();
                if ($el.hasClass('set-time')) set.time = $el.val();
                if ($el.hasClass('set-weight')) set.weight = $el.val();
                if ($el.hasClass('set-rest')) set.rest = $el.val();
            }
            syncHidden();
        });

        $('#ex_close_drawer, #ex_drawer_overlay').on('click', closeDrawer);
        $(document).on('click', '.ex-drawer-item', function () {
            var ex = exercisesCache[$(this).data('id')];
            if (!ex || activeDayIndex === null) return;
            addExerciseToDay(activeDayIndex, ex);
            closeDrawer();
        });
        $(document).on('dragstart', '.ex-drawer-item', function (e) {
            draggedExercise = exercisesCache[$(this).data('id')] || null;
            $('body').addClass('ex-dragging');
            if (e.originalEvent.dataTransfer) {
                e.originalEvent.dataTransfer.effectAllowed = 'copy';
                e.originalEvent.dataTransfer.setData('text/plain', String($(this).data('id')));
            }
        });
        $(document).on('dragend', '.ex-drawer-item', function () {
            draggedExercise = null;
            $('body').removeClass('ex-dragging');
            $('.day-dropzone').removeClass('is-dragover');
        });
        $(document).on('dragenter dragover', '.day-dropzone', function (e) {
            e.preventDefault(); e.stopPropagation();
            $(this).addClass('is-dragover');
            if (e.originalEvent.dataTransfer) e.originalEvent.dataTransfer.dropEffect = 'copy';
        });
        $(document).on('dragleave', '.day-dropzone', function (e) {
            if (!this.contains(e.relatedTarget)) $(this).removeClass('is-dragover');
        });
        $(document).on('drop', '.day-dropzone', function (e) {
            e.preventDefault(); e.stopPropagation();
            $(this).removeClass('is-dragover');
            var dayIndex = $(this).data('day');
            var ex = draggedExercise || exercisesCache[e.originalEvent.dataTransfer.getData('text/plain')];
            if (!ex || !ex.id) return;
            addExerciseToDay(dayIndex, ex);
            closeDrawer();
            draggedExercise = null;
            $('body').removeClass('ex-dragging');
        });
    });
        })(jQuery);
    </script>
@endpush

<x-app-layout :assets="$assets ?? []">
    <div>
        @if(isset($id))
            {{ html()->modelForm($data, 'PATCH', route('workout.update', $id))->attribute('enctype', 'multipart/form-data')->open() }}
        @else
            {{ html()->form('POST', route('workout.store'))->attribute('enctype', 'multipart/form-data')->open() }} 
        @endif

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title"><h4 class="card-title">{{ $pageTitle }}</h4></div>
                        <div class="card-action"><a href="{{ route('workout.index') }}" class="btn btn-sm btn-primary">{{ __('message.back') }}</a></div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.title').' <span class="text-danger">*</span>', 'title')->class('form-control-label') }}
                                {{ html()->text('title', old('title', isset($data) ? $data->title : null))->class('form-control')->attribute('required','required') }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.user').' <span class="text-danger">*</span>')->class('form-control-label') }}
                                {{ html()->select('user_id', $clientOptions, $uid)
                                    ->id('user_id')
                                    ->class('form-group client-global-select')
                                    ->attribute('data-placeholder', __('message.select_name', ['select' => __('message.user')]))
                                    ->attribute('required', 'required')
                                }}
                                <small class="text-muted">{{ __('message.client_or_global_hint') }}</small>
                            </div>

                            <div class="form-group col-md-4 audience-global {{ ($uid === 'global') ? '' : 'd-none' }}">
                                {{ html()->label(__('message.price').' <span class="text-danger">*</span>', 'price')->class('form-control-label') }}
                                {{ html()->number('price', old('price', isset($data) ? $data->price : null))->id('price')->class('form-control')->attribute('min', 0)->attribute('step', '0.01') }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.level'))->class('form-control-label') }}
                                {{ html()->select('level_id', (isset($data) && $data->level) ? [$data->level->id => $data->level->title] : [], old('level_id', isset($data) ? $data->level_id : null))
                                    ->class('select2js form-group')
                                    ->attribute('data-placeholder', __('message.select_name', ['select' => __('message.level')]))
                                    ->attribute('data-ajax--url', route('ajax-list', ['type' => 'level']))
                                }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.workouttype'))->class('form-control-label') }}
                                {{ html()->select('workout_type_id', (isset($data) && $data->workouttype) ? [$data->workouttype->id => $data->workouttype->title] : [], old('workout_type_id', isset($data) ? $data->workout_type_id : null))
                                    ->class('select2js form-group')
                                    ->attribute('data-placeholder', __('message.select_name', ['select' => __('message.workouttype')]))
                                    ->attribute('data-ajax--url', route('ajax-list', ['type' => 'workout_type']))
                                }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.status').' <span class="text-danger">*</span>', 'status')->class('form-control-label') }}
                                {{ html()->select('status', ['active' => __('message.active'), 'inactive' => __('message.inactive')], old('status', isset($data) ? $data->status : 'active'))->class('form-control select2js')->attribute('required','required') }}
                            </div>

                            <div class="form-group col-md-4">
                                <label class="form-control-label">{{ __('message.image') }}</label>
                                <input class="form-control" type="file" name="workout_image" accept="image/*">
                            </div>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">{{ __('message.workout_days') }}</h5>
                            <button type="button" class="btn btn-sm btn-primary" id="add_day_btn">{{ __('message.add_day') }}</button>
                        </div>
                        <div id="days_container"></div>
                        <div id="days_hidden"></div>

                        <hr>
                        {{ html()->submit(__('message.save'))->class('btn btn-md btn-primary float-end') }}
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

    <div class="ex-drawer-overlay" id="ex_drawer_overlay"></div>
    <aside class="ex-drawer" id="ex_drawer">
        <div class="ex-drawer-header">
            <h5 class="mb-0">{{ __('message.exercise_gallery') }}</h5>
            <button type="button" class="btn btn-sm btn-light" id="ex_close_drawer">&times;</button>
        </div>
        <div class="ex-drawer-body" id="ex_drawer_list"></div>
    </aside>
</x-app-layout>
