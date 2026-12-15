@php
    $id = $id ?? null;
    $weeksData = $weeksData ?? [['week_number' => 1, 'days' => [[
        'name_ar' => __('message.day').' 1',
        'name_en' => 'Day 1',
        'weekday' => 'saturday',
        'is_rest' => 0,
        'bulk' => ['sets' => 4, 'reps' => 12, 'max_reps' => 12, 'rpe' => 9, 'rest' => '00:01:00'],
        'sections' => [['title' => 'Section 1', 'reps_type' => 'reps_range', 'sets' => 4, 'reps_min' => 12, 'reps_max' => 12, 'rest' => '00:01:00', 'technique' => '', 'notes' => '', 'exercises' => []]],
    ]]]];
    $filterOptions = $filterOptions ?? ['muscles' => collect(), 'tools' => collect(), 'types' => collect(), 'injuries' => collect(), 'joints' => collect()];
    $techniques = $techniques ?? collect();
    $planType = $planType ?? (isset($data) ? ($data->plan_type ?: 'resistance') : 'resistance');
    $fitnessCategories = $fitnessCategories ?? collect();
    $mobilityCategories = $mobilityCategories ?? collect();
    $isFitness = $planType === 'fitness';
    $isMobility = $planType === 'mobility';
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
        'saturday' => __('message.saturday'),
        'sunday' => __('message.sunday'),
        'monday' => __('message.monday'),
        'tuesday' => __('message.tuesday'),
        'wednesday' => __('message.wednesday'),
        'thursday' => __('message.thursday'),
        'friday' => __('message.friday'),
    ];
@endphp

@push('styles')
<style>
    .wb-layout { display: grid; grid-template-columns: minmax(0,1fr) 340px; gap: 1rem; align-items: start; }
    @media (max-width: 1199px) { .wb-layout { grid-template-columns: 1fr; } }
    .wb-weeks { display: flex; flex-wrap: wrap; gap: .5rem; align-items: center; margin-bottom: 1rem; }
    .wb-week-btn { border: 1px solid #ddd; background: #fff; border-radius: 8px; padding: .35rem .7rem; display: inline-flex; align-items: center; gap: .35rem; }
    .wb-week-btn.active { background: #111; color: #fff; border-color: #111; }
    .wb-days { display: flex; flex-wrap: wrap; gap: .4rem; margin-bottom: 1rem; }
    .wb-day-btn { border: 1px solid #ddd; background: #f7f7f7; border-radius: 8px; padding: .4rem .75rem; display: inline-flex; align-items: center; gap: .35rem; }
    .wb-day-btn.active { background: #222; color: #fff; border-color: #222; }
    .wb-bulk { background: #f5f5f5; border-radius: 10px; padding: .85rem; margin-bottom: 1rem; }
    .wb-section { border: 1px solid #e5e5e5; border-radius: 12px; padding: 1rem; margin-bottom: 1rem; background: #fff; position: relative; }
    .wb-dropzone { border: 2px dashed #bbb; border-radius: 10px; min-height: 90px; display: flex; align-items: center; justify-content: center; color: #777; margin-top: .75rem; transition: .2s; }
    .wb-dropzone.is-dragover { border-color: #0d6efd; background: rgba(13,110,253,.06); }
    .wb-ex { display: flex; gap: .65rem; align-items: center; border: 1px solid #eee; border-radius: 10px; padding: .5rem; margin-top: .5rem; background: #fafafa; }
    .wb-ex img { width: 56px; height: 40px; object-fit: cover; border-radius: 6px; }
    .wb-ex .meta { flex: 1; min-width: 0; }
    .wb-list-panel { position: sticky; top: 1rem; border: 1px solid #eee; border-radius: 12px; background: #fff; max-height: calc(100vh - 120px); display: flex; flex-direction: column; overflow: hidden; }
    .wb-list-head { padding: .85rem 1rem; border-bottom: 1px solid #eee; font-weight: 700; letter-spacing: .02em; }
    .wb-list-filters { padding: .75rem 1rem; border-bottom: 1px solid #f0f0f0; display: grid; gap: .5rem; }
    .wb-list-body { padding: .75rem 1rem; overflow-y: auto; flex: 1; }
    .wb-card { border: 1px solid #eee; border-radius: 12px; overflow: hidden; margin-bottom: .85rem; cursor: grab; background: #fff; user-select: none; }
    .wb-card img { width: 100%; aspect-ratio: 16/9; object-fit: cover; background: #eee; pointer-events: none; }
    .wb-card .body { padding: .65rem .75rem; }
    .wb-card .name { font-weight: 700; margin: 0 0 .4rem; font-size: .92rem; }
    .wb-tags { display: flex; flex-wrap: wrap; gap: .3rem; }
    .wb-tag { font-size: .7rem; border-radius: 999px; padding: .15rem .45rem; font-weight: 600; }
    .wb-tag.tool { background: #dbeafe; color: #1d4ed8; }
    .wb-tag.muscle { background: #ede9fe; color: #6d28d9; }
    .wb-tag.type { background: #e5e7eb; color: #374151; }
    body.wb-dragging .wb-dropzone { outline: 2px solid rgba(13,110,253,.25); }
    .wb-summary { font-size: .85rem; color: #666; margin-bottom: .75rem; }
</style>
@endpush

@push('scripts')
<script>
(function ($) {
    var weeksState = @json($weeksData);
    var activeWeek = 0;
    var activeDay = 0;
    var draggedExercise = null;
    var exercisesCache = {};
    var listUrl = @json(route('workout.exercise.gallery.json'));
    var weekdays = @json($weekdays);
    var filterOptions = @json($filterOptions);
    var techniques = @json($techniques ?? []);
    var labels = {
        week: @json(__('message.week')),
        day: @json(__('message.day')),
        arabicName: @json(__('message.arabic_name')),
        englishName: @json(__('message.english_name')),
        type: @json(__('message.type')),
        bulkActions: @json(__('message.bulk_actions')),
        updateAllDays: @json(__('message.update_all_days')),
        sets: @json(__('message.sets')),
        reps: @json(__('message.reps')),
        maxReps: @json(__('message.max_reps')),
        rpe: @json(__('message.rpe')),
        rest: @json(__('message.rest')),
        section: @json(__('message.section')),
        repsType: @json(__('message.reps_type')),
        repsRange: @json(__('message.reps_range')),
        technique: @json(__('message.technique')),
        notes: @json(__('message.notes')),
        dropHere: @json(__('message.drop_exercises_here')),
        remove: @json(__('message.remove_exercise')),
        addSection: @json(__('message.add_section')),
        search: @json(__('message.search')),
        selectMuscles: @json(__('message.select_muscles')),
        selectTools: @json(__('message.select_tools')),
        selectTypes: @json(__('message.select_types')),
        selectJoint: @json(__('message.select_joint')),
        selectInjures: @json(__('message.select_injures')),
        noExercises: @json(__('message.no_exercises_yet')),
        exercisesOf: @json(__('message.day_exercises_of_week')),
        weekName: @json(__('message.week_name')),
        time: @json(__('message.time')),
        restMax: @json(__('message.rest_max')),
        all: @json(__('message.all')),
        workoutKeyValue: @json(__('message.workout_key_value'))
    };
    var isFitness = @json($isFitness);
    var isMobility = @json($isMobility);
    var repsTypeOptions = @json($repsTypeOptions ?? ['reps_range' => __('message.reps_range'), 'all' => __('message.all')]);
    var defaultRepsType = @json(
        ($weeksData[0]['days'][0]['sections'][0]['reps_type'] ?? null)
        ?: (($isFitness ?? false) ? 'all' : 'reps_range')
    );

    function ensureActive() {
        if (!weeksState.length) {
            weeksState = [{ week_number: 1, week_name: '', days: [defaultDay(0)] }];
        }
        if (activeWeek >= weeksState.length) activeWeek = weeksState.length - 1;
        if (!weeksState[activeWeek].days) weeksState[activeWeek].days = [];
        if (!weeksState[activeWeek].days.length) weeksState[activeWeek].days.push(defaultDay(0));
        if (activeDay >= weeksState[activeWeek].days.length) activeDay = 0;
    }

    function repsTypeSelectHtml(selected) {
        var html = '';
        Object.keys(repsTypeOptions).forEach(function (value) {
            html += '<option value="'+value+'"'+(selected === value ? ' selected' : '')+'>'+repsTypeOptions[value]+'</option>';
        });
        return html;
    }

    function defaultSection(n) {
        return {
            title: labels.section + ' ' + (n || 1),
            reps_type: defaultRepsType || 'reps_range',
            sets: 4,
            reps_min: 12,
            reps_max: 12,
            time: '00:00:00',
            rest: '00:01:00',
            rest_max: 0,
            technique: '',
            resistance_technique_id: null,
            notes: '',
            exercises: []
        };
    }

    function techniqueOptionsHtml(selectedId) {
        var html = '<option value="">-</option>';
        (techniques || []).forEach(function (t) {
            html += '<option value="'+t.id+'" data-has-value="'+(t.has_value ? 1 : 0)+'"'+(String(selectedId) === String(t.id) ? ' selected' : '')+'>'+$('<div>').text(t.name||'').html()+'</option>';
        });
        return html;
    }

    function defaultDay(i) {
        return {
            name_ar: labels.day + ' ' + (i + 1),
            name_en: 'Day ' + (i + 1),
            weekday: Object.keys(weekdays)[i % 7],
            is_rest: 0,
            bulk: { sets: 4, reps: 12, max_reps: 12, rpe: 9, rest: '00:01:00' },
            sections: [defaultSection(1)]
        };
    }

    function currentDay() {
        ensureActive();
        return weeksState[activeWeek].days[activeDay];
    }

    function syncHidden() {
        $('#weeks_json').val(JSON.stringify(weeksState));
    }

    function weekdayOptions(selected) {
        var html = '';
        Object.keys(weekdays).forEach(function (key) {
            html += '<option value="'+key+'"'+(selected === key ? ' selected' : '')+'>'+weekdays[key]+'</option>';
        });
        return html;
    }

    function countDayStats(day) {
        var sets = 0, sections = (day.sections || []).length;
        (day.sections || []).forEach(function (sec) {
            sets += (parseInt(sec.sets, 10) || 0) * ((sec.exercises || []).length || 0);
        });
        return { sets: sets, sections: sections };
    }

    function renderWeeks() {
        ensureActive();
        var html = '<span class="me-2 fw-semibold">'+labels.week+'</span>';
        weeksState.forEach(function (week, wi) {
            html += '<button type="button" class="wb-week-btn'+(wi === activeWeek ? ' active' : '')+'" data-week="'+wi+'">'+labels.week+' #'+(week.week_number || (wi+1));
            if (weeksState.length > 1) html += ' <span class="text-danger remove-week" data-week="'+wi+'">&times;</span>';
            html += '</button>';
        });
        html += '<button type="button" class="btn btn-sm btn-outline-primary" id="add_week_btn">+</button>';
        html += '<button type="button" class="btn btn-sm btn-outline-secondary" id="dup_week_btn" title="duplicate">⧉</button>';
        html += '<div class="ms-auto" style="min-width:220px"><label class="small mb-0">'+labels.weekName+'</label>';
        html += '<input type="text" class="form-control form-control-sm week-name-input" value="'+$('<div>').text(weeksState[activeWeek].week_name||'').html()+'"></div>';
        $('#weeks_bar').html(html);

        var dayHtml = '';
        weeksState[activeWeek].days.forEach(function (day, di) {
            var label = weekdays[day.weekday] || (day.name_en || labels.day + ' ' + (di+1));
            dayHtml += '<button type="button" class="wb-day-btn'+(di === activeDay ? ' active' : '')+'" data-day="'+di+'">'+label;
            if (weeksState[activeWeek].days.length > 1) dayHtml += ' <span class="text-danger remove-day" data-day="'+di+'">&times;</span>';
            dayHtml += '</button>';
        });
        dayHtml += '<button type="button" class="btn btn-sm btn-outline-primary" id="add_day_btn">+</button>';
        $('#days_bar').html(dayHtml);

        renderDayEditor();
        syncHidden();
    }

    function renderDayEditor() {
        var day = currentDay();
        var stats = countDayStats(day);
        var html = '';
        html += '<div class="row g-2 mb-3">';
        html += '<div class="col-md-4"><label class="small">'+labels.arabicName+'</label><input type="text" class="form-control day-name-ar" value="'+$('<div>').text(day.name_ar||'').html()+'"></div>';
        html += '<div class="col-md-4"><label class="small">'+labels.englishName+'</label><input type="text" class="form-control day-name-en" value="'+$('<div>').text(day.name_en||'').html()+'"></div>';
        html += '<div class="col-md-4"><label class="small">'+labels.type+'</label><select class="form-control day-weekday">'+weekdayOptions(day.weekday||'saturday')+'</select></div>';
        html += '</div>';

        day.bulk = day.bulk || { sets: 4, reps: 12, max_reps: 12, rpe: 9, rest: '00:01:00' };
        html += '<div class="wb-bulk"><div class="d-flex justify-content-between align-items-center mb-2"><strong>'+labels.bulkActions+'</strong><button type="button" class="btn btn-sm btn-dark" id="update_all_days_btn">'+labels.updateAllDays+'</button></div>';
        html += '<div class="row g-2">';
        html += '<div class="col"><label class="small">'+labels.sets+'</label><input type="number" min="0" class="form-control form-control-sm bulk-sets" value="'+(day.bulk.sets??4)+'"></div>';
        html += '<div class="col"><label class="small">'+labels.reps+'</label><input type="number" min="0" class="form-control form-control-sm bulk-reps" value="'+(day.bulk.reps??12)+'"></div>';
        if (!isFitness && !isMobility) {
            html += '<div class="col"><label class="small">'+labels.maxReps+'</label><input type="number" min="0" class="form-control form-control-sm bulk-max-reps" value="'+(day.bulk.max_reps??12)+'"></div>';
            html += '<div class="col"><label class="small">'+labels.rpe+'</label><input type="number" min="0" class="form-control form-control-sm bulk-rpe" value="'+(day.bulk.rpe??9)+'"></div>';
        }
        html += '<div class="col"><label class="small">'+labels.rest+'</label><input type="text" class="form-control form-control-sm bulk-rest" value="'+(day.bulk.rest||'00:01:00')+'"></div>';
        html += '</div></div>';

        html += '<div class="wb-summary d-flex justify-content-between align-items-center">';
        html += '<span>'+labels.exercisesOf.replace(':day', (activeDay+1)).replace(':week', (activeWeek+1)).replace(':sets', stats.sets).replace(':sections', stats.sections)+'</span>';
        html += '<button type="button" class="btn btn-sm btn-outline-primary" id="add_section_btn">'+labels.addSection+'</button>';
        html += '</div>';

        (day.sections || []).forEach(function (sec, si) {
            html += '<div class="wb-section" data-section="'+si+'">';
            html += '<div class="d-flex justify-content-between align-items-center mb-2">';
            html += '<strong>'+$('<div>').text(sec.title || (labels.section+' '+(si+1))).html()+'</strong>';
            html += '<div><button type="button" class="btn btn-sm btn-outline-secondary dup-section" data-section="'+si+'">⧉</button> ';
            html += '<button type="button" class="btn btn-sm btn-outline-danger remove-section" data-section="'+si+'">&times;</button></div></div>';
            html += '<div class="row g-2">';
            html += '<div class="col-md-2"><label class="small">'+labels.repsType+'</label><select class="form-control form-control-sm sec-reps-type">'+repsTypeSelectHtml(sec.reps_type || defaultRepsType || 'reps_range')+'</select></div>';
            html += '<div class="col-md-1"><label class="small">'+labels.sets+'</label><input type="number" min="0" class="form-control form-control-sm sec-sets" value="'+(sec.sets??'')+'"></div>';
            html += '<div class="col-md-2"><label class="small">'+labels.reps+'</label><div class="d-flex gap-1"><input type="number" min="0" class="form-control form-control-sm sec-reps-min" value="'+(sec.reps_min??'')+'"><input type="number" min="0" class="form-control form-control-sm sec-reps-max" value="'+(sec.reps_max??'')+'"></div></div>';
            html += '<div class="col-md-2"><label class="small">'+labels.time+'</label><input type="text" class="form-control form-control-sm sec-time" value="'+(sec.time||'00:00:00')+'"></div>';
            html += '<div class="col-md-2"><label class="small">'+labels.rest+'</label><div class="d-flex gap-1 align-items-center"><input type="text" class="form-control form-control-sm sec-rest" value="'+(sec.rest||'')+'"><label class="small mb-0"><input type="checkbox" class="sec-rest-max" '+(sec.rest_max ? 'checked' : '')+'> '+labels.restMax+'</label></div></div>';
            if (!isFitness && !isMobility) {
                var techHasValue = false;
                (techniques || []).forEach(function (t) {
                    if (String(t.id) === String(sec.resistance_technique_id) && t.has_value) techHasValue = true;
                });
                html += '<div class="col-md-2"><label class="small">'+labels.technique+'</label><select class="form-control form-control-sm sec-technique">'+techniqueOptionsHtml(sec.resistance_technique_id)+'</select></div>';
                html += '<div class="col-md-1 sec-technique-value-wrap'+(techHasValue ? '' : ' d-none')+'"><label class="small">'+labels.workoutKeyValue+'</label><input type="text" class="form-control form-control-sm sec-technique-value" value="'+$('<div>').text(sec.technique||'').html()+'"></div>';
            }
            html += '<div class="col-md-2"><label class="small">'+labels.notes+'</label><input type="text" class="form-control form-control-sm sec-notes" value="'+$('<div>').text(sec.notes||'').html()+'"></div>';
            html += '</div>';
            html += '<div class="wb-dropzone" data-section="'+si+'">'+labels.dropHere+'</div>';
            (sec.exercises || []).forEach(function (ex, ei) {
                html += '<div class="wb-ex" data-section="'+si+'" data-ex="'+ei+'">';
                html += '<img src="'+(ex.image_url || '{{ asset('images/file.png') }}')+'" alt="">';
                html += '<div class="meta"><strong>'+$('<div>').text(ex.title||'').html()+'</strong></div>';
                html += '<button type="button" class="btn btn-sm btn-danger remove-ex">'+labels.remove+'</button></div>';
            });
            html += '</div>';
        });

        $('#day_editor').html(html);
        syncHidden();
    }

    function addExerciseToSection(sectionIndex, exercise) {
        var day = currentDay();
        day.sections = day.sections || [];
        if (!day.sections[sectionIndex]) return;
        day.sections[sectionIndex].exercises = day.sections[sectionIndex].exercises || [];
        day.sections[sectionIndex].exercises.push({
            video_gallery_id: exercise.id,
            exercise_id: exercise.source_exercise_id || null,
            title: exercise.title,
            image_url: exercise.image_url,
            duration: exercise.duration || null
        });
        renderDayEditor();
    }

    function loadExerciseList() {
        var params = {
            q: $('#ex_search').val() || '',
            muscle_id: $('#ex_muscle').val() || '',
            tool_id: $('#ex_tool').val() || '',
            type_id: $('#ex_type').val() || '',
            injury_id: $('#ex_injury').val() || '',
            joint_id: $('#ex_joint').val() || ''
        };
        var $list = $('#ex_list_body');
        $list.html('<div class="text-center text-muted py-4">...</div>');
        $.getJSON(listUrl, params).done(function (res) {
            var items = (res && res.data) ? res.data : [];
            if (!items.length) {
                $list.html('<div class="text-center text-muted py-4">'+labels.noExercises+'</div>');
                return;
            }
            var html = '';
            exercisesCache = {};
            items.forEach(function (ex) {
                exercisesCache[ex.id] = ex;
                html += '<div class="wb-card" draggable="true" data-id="'+ex.id+'">';
                html += '<img src="'+(ex.image_url || '{{ asset('images/file.png') }}')+'" alt="" draggable="false">';
                html += '<div class="body"><p class="name">'+$('<div>').text(ex.title||'').html()+'</p><div class="wb-tags">';
                (ex.tools || []).forEach(function (t) { html += '<span class="wb-tag tool">'+$('<div>').text(t).html()+'</span>'; });
                (ex.injuries || []).forEach(function (t) { html += '<span class="wb-tag tool">'+$('<div>').text(t).html()+'</span>'; });
                (ex.muscles || []).forEach(function (t) { html += '<span class="wb-tag muscle">'+$('<div>').text(t).html()+'</span>'; });
                (ex.types || []).forEach(function (t) { html += '<span class="wb-tag type">'+$('<div>').text(t).html()+'</span>'; });
                html += '</div></div></div>';
            });
            $list.html(html);
        }).fail(function () {
            $list.html('<div class="text-center text-danger py-4">Error</div>');
        });
    }

    function bindClientSelect() {
        if (!$('#user_id').length || !$.fn.select2) return;
        $('#user_id').select2({
            width: '100%',
            allowClear: false,
            ajax: {
                url: @json(route('ajax-list', ['type' => 'user'])),
                dataType: 'json',
                delay: 250,
                data: function (params) { return { q: params.term || '', page: params.page || 1 }; },
                processResults: function (data) {
                    var results = [{ id: 'global', text: @json(__('message.global')) }];
                    (data.results || data.data || []).forEach(function (row) {
                        results.push({ id: row.id, text: row.text || ('#'+row.id+' - '+(row.display_name || row.name || '')) });
                    });
                    return { results: results };
                }
            }
        }).on('change', function () {
            $('.audience-global').toggleClass('d-none', $(this).val() !== 'global');
        });
    }

    $(function () {
        renderWeeks();
        loadExerciseList();
        bindClientSelect();

        $(document).on('click', '.wb-week-btn', function (e) {
            if ($(e.target).hasClass('remove-week')) return;
            activeWeek = parseInt($(this).data('week'), 10);
            activeDay = 0;
            renderWeeks();
        });
        $(document).on('click', '#add_week_btn', function () {
            weeksState.push({ week_number: weeksState.length + 1, week_name: '', days: [defaultDay(0)] });
            activeWeek = weeksState.length - 1;
            activeDay = 0;
            renderWeeks();
        });
        $(document).on('click', '#dup_week_btn', function () {
            var copy = JSON.parse(JSON.stringify(weeksState[activeWeek]));
            copy.week_number = weeksState.length + 1;
            weeksState.push(copy);
            activeWeek = weeksState.length - 1;
            activeDay = 0;
            renderWeeks();
        });
        $(document).on('click', '.remove-week', function (e) {
            e.stopPropagation();
            if (weeksState.length <= 1) return;
            var wi = parseInt($(this).data('week'), 10);
            weeksState.splice(wi, 1);
            weeksState.forEach(function (w, i) { w.week_number = i + 1; });
            activeWeek = Math.min(activeWeek, weeksState.length - 1);
            activeDay = 0;
            renderWeeks();
        });

        $(document).on('click', '.wb-day-btn', function (e) {
            if ($(e.target).hasClass('remove-day')) return;
            activeDay = parseInt($(this).data('day'), 10);
            renderWeeks();
        });
        $(document).on('click', '#add_day_btn', function () {
            weeksState[activeWeek].days.push(defaultDay(weeksState[activeWeek].days.length));
            activeDay = weeksState[activeWeek].days.length - 1;
            renderWeeks();
        });
        $(document).on('click', '.remove-day', function (e) {
            e.stopPropagation();
            if (weeksState[activeWeek].days.length <= 1) return;
            var di = parseInt($(this).data('day'), 10);
            weeksState[activeWeek].days.splice(di, 1);
            activeDay = Math.min(activeDay, weeksState[activeWeek].days.length - 1);
            renderWeeks();
        });

        $(document).on('input change', '.week-name-input', function () {
            weeksState[activeWeek].week_name = $(this).val();
            syncHidden();
        });
        $(document).on('input change', '.day-name-ar', function () { currentDay().name_ar = $(this).val(); syncHidden(); });
        $(document).on('input change', '.day-name-en', function () { currentDay().name_en = $(this).val(); syncHidden(); });
        $(document).on('change', '.day-weekday', function () { currentDay().weekday = $(this).val(); renderWeeks(); });

        $(document).on('input change', '.bulk-sets', function () { currentDay().bulk.sets = $(this).val(); syncHidden(); });
        $(document).on('input change', '.bulk-reps', function () { currentDay().bulk.reps = $(this).val(); syncHidden(); });
        $(document).on('input change', '.bulk-max-reps', function () { currentDay().bulk.max_reps = $(this).val(); syncHidden(); });
        $(document).on('input change', '.bulk-rpe', function () { currentDay().bulk.rpe = $(this).val(); syncHidden(); });
        $(document).on('input change', '.bulk-rest', function () { currentDay().bulk.rest = $(this).val(); syncHidden(); });

        $(document).on('click', '#update_all_days_btn', function () {
            var bulk = currentDay().bulk || {};
            (currentDay().sections || []).forEach(function (sec) {
                sec.sets = bulk.sets;
                sec.reps_min = bulk.reps;
                sec.reps_max = bulk.max_reps;
                sec.rest = bulk.rest;
            });
            renderDayEditor();
        });

        $(document).on('click', '#add_section_btn', function () {
            var day = currentDay();
            day.sections = day.sections || [];
            day.sections.push(defaultSection(day.sections.length + 1));
            renderDayEditor();
        });
        $(document).on('click', '.dup-section', function () {
            var si = parseInt($(this).data('section'), 10);
            var day = currentDay();
            var copy = JSON.parse(JSON.stringify(day.sections[si]));
            copy.title = (copy.title || labels.section) + ' copy';
            day.sections.splice(si + 1, 0, copy);
            renderDayEditor();
        });
        $(document).on('click', '.remove-section', function () {
            var day = currentDay();
            if ((day.sections || []).length <= 1) return;
            day.sections.splice(parseInt($(this).data('section'), 10), 1);
            renderDayEditor();
        });

        $(document).on('input change', '.wb-section .sec-sets', function () {
            var si = $(this).closest('.wb-section').data('section');
            currentDay().sections[si].sets = $(this).val();
            syncHidden();
        });
        $(document).on('input change', '.wb-section .sec-reps-min', function () {
            var si = $(this).closest('.wb-section').data('section');
            currentDay().sections[si].reps_min = $(this).val();
            syncHidden();
        });
        $(document).on('input change', '.wb-section .sec-reps-max', function () {
            var si = $(this).closest('.wb-section').data('section');
            currentDay().sections[si].reps_max = $(this).val();
            syncHidden();
        });
        $(document).on('input change', '.wb-section .sec-rest', function () {
            var si = $(this).closest('.wb-section').data('section');
            currentDay().sections[si].rest = $(this).val();
            syncHidden();
        });
        $(document).on('input change', '.wb-section .sec-time', function () {
            var si = $(this).closest('.wb-section').data('section');
            currentDay().sections[si].time = $(this).val();
            syncHidden();
        });
        $(document).on('change', '.wb-section .sec-rest-max', function () {
            var si = $(this).closest('.wb-section').data('section');
            currentDay().sections[si].rest_max = $(this).is(':checked') ? 1 : 0;
            syncHidden();
        });
        $(document).on('change', '.wb-section .sec-technique', function () {
            var si = $(this).closest('.wb-section').data('section');
            var $opt = $(this).find('option:selected');
            var id = $(this).val() || null;
            var hasValue = String($opt.data('has-value') || '0') === '1';
            var $wrap = $(this).closest('.wb-section').find('.sec-technique-value-wrap');
            currentDay().sections[si].resistance_technique_id = id ? parseInt(id, 10) : null;
            if (!hasValue) {
                currentDay().sections[si].technique = id ? $opt.text() : '';
                $wrap.addClass('d-none').find('.sec-technique-value').val('');
            } else {
                $wrap.removeClass('d-none');
                if (!currentDay().sections[si].technique) {
                    currentDay().sections[si].technique = '';
                }
            }
            syncHidden();
        });
        $(document).on('input change', '.wb-section .sec-technique-value', function () {
            var si = $(this).closest('.wb-section').data('section');
            currentDay().sections[si].technique = $(this).val();
            syncHidden();
        });
        $(document).on('input change', '.wb-section .sec-notes', function () {
            var si = $(this).closest('.wb-section').data('section');
            currentDay().sections[si].notes = $(this).val();
            syncHidden();
        });
        $(document).on('change', '.wb-section .sec-reps-type', function () {
            var si = $(this).closest('.wb-section').data('section');
            currentDay().sections[si].reps_type = $(this).val();
            syncHidden();
        });

        $(document).on('click', '.remove-ex', function () {
            var $ex = $(this).closest('.wb-ex');
            currentDay().sections[$ex.data('section')].exercises.splice($ex.data('ex'), 1);
            renderDayEditor();
        });

        $(document).on('dragstart', '.wb-card', function (e) {
            draggedExercise = exercisesCache[$(this).data('id')] || null;
            e.originalEvent.dataTransfer.setData('text/plain', String($(this).data('id')));
            $('body').addClass('wb-dragging');
        });
        $(document).on('dragend', '.wb-card', function () {
            draggedExercise = null;
            $('body').removeClass('wb-dragging');
            $('.wb-dropzone').removeClass('is-dragover');
        });
        $(document).on('dragover', '.wb-dropzone', function (e) {
            e.preventDefault();
            $(this).addClass('is-dragover');
        });
        $(document).on('dragleave', '.wb-dropzone', function () {
            $(this).removeClass('is-dragover');
        });
        $(document).on('drop', '.wb-dropzone', function (e) {
            e.preventDefault();
            $(this).removeClass('is-dragover');
            $('body').removeClass('wb-dragging');
            var si = parseInt($(this).data('section'), 10);
            var id = e.originalEvent.dataTransfer.getData('text/plain');
            var ex = draggedExercise || exercisesCache[id];
            if (ex) addExerciseToSection(si, ex);
            draggedExercise = null;
        });

        var filterTimer = null;
        $('#ex_search, #ex_muscle, #ex_tool, #ex_type, #ex_joint, #ex_injury').on('input change', function () {
            clearTimeout(filterTimer);
            filterTimer = setTimeout(loadExerciseList, 250);
        });

        $('form').on('submit', function () { syncHidden(); });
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

        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                        <div class="header-title"><h4 class="card-title">{{ $pageTitle }}</h4></div>
                        <div class="card-action">
                            <a href="{{ $isMobility ? route('mobility-plan.index') : ($isFitness ? route('fitness-plan.index') : route('workout.index')) }}" class="btn btn-sm btn-primary">{{ __('message.back') }}</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <input type="hidden" name="plan_type" value="{{ $planType }}">
                        <div class="row">
                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.title').' <span class="text-danger">*</span>', 'title')->class('form-control-label') }}
                                {{ html()->text('title', old('title', isset($data) ? $data->title : null))->class('form-control')->attribute('required','required')->attribute('placeholder', __('message.enter_name', ['name' => __('message.title')])) }}
                            </div>
                            @if($isFitness || $isMobility)
                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.categories'))->class('form-control-label') }}
                                @if($isMobility)
                                    {{ html()->select('mobility_category_id', ['' => __('message.select_name', ['select' => __('message.categories')])] + $mobilityCategories->toArray(), old('mobility_category_id', isset($data) ? $data->mobility_category_id : null))->class('form-control select2js') }}
                                @else
                                    {{ html()->select('fitness_category_id', ['' => __('message.select_name', ['select' => __('message.categories')])] + $fitnessCategories->toArray(), old('fitness_category_id', isset($data) ? $data->fitness_category_id : null))->class('form-control select2js') }}
                                @endif
                            </div>
                            @endif
                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.user').' <span class="text-danger">*</span>')->class('form-control-label') }}
                                {{ html()->select('user_id', $clientOptions, $uid)
                                    ->id('user_id')
                                    ->class('form-group client-global-select')
                                    ->attribute('data-placeholder', __('message.select_name', ['select' => __('message.user')]))
                                    ->attribute('required', 'required')
                                }}
                            </div>
                            @if(!$isFitness && !$isMobility)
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
                            @endif
                            <div class="form-group col-md-4">
                                @if($isFitness || $isMobility)
                                    <label class="form-control-label d-block">{{ __('message.active') }}</label>
                                    <div class="form-check form-switch">
                                        <input type="hidden" name="status" value="inactive">
                                        <input type="checkbox" class="form-check-input" name="status" id="status_active" value="active" {{ old('status', isset($data) ? $data->status : 'active') === 'active' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status_active">{{ __('message.toggle_active_workout') }}</label>
                                    </div>
                                @else
                                    {{ html()->label(__('message.status').' <span class="text-danger">*</span>', 'status')->class('form-control-label') }}
                                    {{ html()->select('status', ['active' => __('message.active'), 'inactive' => __('message.inactive')], old('status', isset($data) ? $data->status : 'active'))->class('form-control select2js')->attribute('required','required') }}
                                @endif
                            </div>
                            @if($isFitness || $isMobility)
                            <div class="form-group col-md-4">
                                <label class="form-control-label d-block">{{ __('message.set_free') }}</label>
                                <div class="form-check form-switch">
                                    <input type="checkbox" class="form-check-input" name="is_free" id="is_free" value="1" {{ old('is_free', isset($data) ? $data->is_free : false) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_free">{{ __('message.set_free_hint') }}</label>
                                </div>
                            </div>
                            @endif
                            @if(!$isFitness && !$isMobility)
                            <div class="form-group col-md-4">
                                <label class="form-control-label">{{ __('message.image') }}</label>
                                <input class="form-control" type="file" name="workout_image" accept="image/*">
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

        <div class="wb-layout">
            <div class="card">
                <div class="card-header"><h5 class="mb-0">{{ $isMobility ? __('message.mobility_container') : ($isFitness ? __('message.fitness_container') : __('message.workout_container')) }}</h5></div>
                <div class="card-body">
                    <div id="weeks_bar" class="wb-weeks"></div>
                    <div id="days_bar" class="wb-days"></div>
                    <div id="day_editor"></div>
                    <input type="hidden" name="weeks_json" id="weeks_json" value="">
                    <div class="mt-3 text-end">
                        {{ html()->submit(__('message.save'))->class('btn btn-md btn-primary') }}
                    </div>
                </div>
            </div>

            <aside class="wb-list-panel">
                <div class="wb-list-head">{{ __('message.exercises_list') }}</div>
                <div class="wb-list-filters">
                    <input type="search" id="ex_search" class="form-control form-control-sm" placeholder="{{ __('message.search') }}...">
                    <select id="ex_muscle" class="form-control form-control-sm">
                        <option value="">{{ __('message.select_muscles') }}</option>
                        @foreach($filterOptions['muscles'] as $opt)
                            <option value="{{ $opt->id }}">{{ $opt->title }}</option>
                        @endforeach
                    </select>
                    @if($isMobility)
                        <select id="ex_joint" class="form-control form-control-sm">
                            <option value="">{{ __('message.select_joint') }}</option>
                            @foreach($filterOptions['joints'] ?? [] as $opt)
                                <option value="{{ $opt->id }}">{{ $opt->title }}</option>
                            @endforeach
                        </select>
                        <select id="ex_injury" class="form-control form-control-sm">
                            <option value="">{{ __('message.select_injures') }}</option>
                            @foreach($filterOptions['injuries'] ?? [] as $opt)
                                <option value="{{ $opt->id }}">{{ $opt->title }}</option>
                            @endforeach
                        </select>
                    @else
                        <select id="ex_tool" class="form-control form-control-sm">
                            <option value="">{{ __('message.select_tools') }}</option>
                            @foreach($filterOptions['tools'] as $opt)
                                <option value="{{ $opt->id }}">{{ $opt->title }}</option>
                            @endforeach
                        </select>
                        <select id="ex_type" class="form-control form-control-sm">
                            <option value="">{{ __('message.select_types') }}</option>
                            @foreach($filterOptions['types'] as $opt)
                                <option value="{{ $opt->id }}">{{ $opt->title }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>
                <div class="wb-list-body" id="ex_list_body"></div>
            </aside>
        </div>

        @if(isset($id))
            {{ html()->closeModelForm() }}
        @else
            {{ html()->form()->close() }}
        @endif
    </div>
</x-app-layout>
