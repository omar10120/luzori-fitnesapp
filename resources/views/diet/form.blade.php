@php
    $id = $id ?? null;
    $mealsData = $mealsData ?? [
        ['name' => __('message.breakfast'), 'foods' => []],
        ['name' => __('message.lunch'), 'foods' => []],
        ['name' => __('message.dinner'), 'foods' => []],
    ];
    $selectedUser = null;
    if (old('user_id', isset($data) ? $data->user_id : ($prefillUserId ?? null))) {
        $uid = old('user_id', isset($data) ? $data->user_id : $prefillUserId);
        $selectedUser = \App\Models\User::find($uid);
    }
@endphp

@push('styles')
<style>
    .diet-macro-input[readonly] { background: #f7f7f7; }
    .meal-card {
        border: 1px solid #e8e8e8;
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 1rem;
        background: #fff;
    }
    .meal-foods { min-height: 90px; }
    .meal-dropzone {
        border: 2px dashed #ccc;
        border-radius: 10px;
        padding: 1rem;
        text-align: center;
        color: #777;
        margin-bottom: .75rem;
        transition: .2s;
    }
    .meal-dropzone.is-dragover {
        border-color: var(--bs-primary, #0d6efd);
        background: rgba(13,110,253,.06);
    }
    .meal-food-item {
        display: flex;
        align-items: center;
        gap: .75rem;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: .6rem .75rem;
        margin-bottom: .5rem;
        background: #fafafa;
    }
    .meal-food-item img {
        width: 56px; height: 56px; object-fit: cover; border-radius: 8px; background: #ddd;
    }
    .meal-food-item .meta { flex: 1; min-width: 0; }
    .meal-food-item .meta strong { display: block; }
    .meal-food-item .meta small { color: #777; }
    .fg-drawer-overlay {
        position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 1040;
        opacity: 0; visibility: hidden; transition: .25s;
    }
    .fg-drawer-overlay.open { opacity: 1; visibility: visible; }
    .fg-drawer {
        position: fixed; top: 0; inset-inline-end: 0; width: min(420px, 94vw); height: 100vh;
        background: #fff; z-index: 1050; box-shadow: -8px 0 24px rgba(0,0,0,.12);
        transform: translateX(110%); transition: transform .3s ease; display: flex; flex-direction: column;
    }
    [dir="rtl"] .fg-drawer { transform: translateX(-110%); box-shadow: 8px 0 24px rgba(0,0,0,.12); }
    .fg-drawer.open { transform: translateX(0) !important; }
    .fg-drawer-header {
        padding: 1rem 1.25rem; border-bottom: 1px solid #eee;
        display: flex; align-items: center; justify-content: space-between;
    }
    .fg-drawer-body { padding: 1rem; overflow-y: auto; flex: 1; }
    .fg-drawer-item {
        display: flex; flex-direction: column; gap: .5rem; padding: .75rem;
        border: 1px solid #eee; border-radius: 12px; margin-bottom: .85rem;
        cursor: grab; background: #fff; user-select: none;
    }
    .fg-drawer-item img {
        width: 100%; aspect-ratio: 16/9; object-fit: cover; border-radius: 10px;
        background: #eee; pointer-events: none;
    }
    .fg-drawer-item .name { font-weight: 700; margin: 0; }
    .fg-drawer-item .stats { font-size: .8rem; color: #666; }
    body.fg-dragging .fg-drawer-overlay { pointer-events: none; background: rgba(0,0,0,.15); }
    body.fg-dragging .meal-dropzone {
        border-color: var(--bs-primary, #0d6efd);
        outline: 2px solid rgba(13,110,253,.3);
        position: relative; z-index: 1060;
    }
</style>
@endpush

@push('scripts')
<script>
(function ($) {
    var mealsState = @json($mealsData);
    var activeMealIndex = null;
    var draggedFood = null;
    var foodsLoaded = false;
    var foodsCache = {};
    var listUrl = @json(route('foodgallery.list.json'));

    function round2(n) { return Math.round((Number(n) || 0) * 100) / 100; }

    function foodMacros(food, grams) {
        var base = Number(food.servings) || 100;
        var factor = base > 0 ? (Number(grams) || 0) / base : 0;
        return {
            calories: round2((food.calories || 0) * factor),
            carbs: round2((food.carbs || 0) * factor),
            protein: round2((food.protein || 0) * factor),
            fat: round2((food.fat || 0) * factor),
            servings: round2(factor)
        };
    }

    function recalculateTotals() {
        var totals = { calories: 0, carbs: 0, protein: 0, fat: 0, servings: 0 };
        mealsState.forEach(function (meal) {
            (meal.foods || []).forEach(function (f) {
                var m = foodMacros(f, f.grams);
                totals.calories += m.calories;
                totals.carbs += m.carbs;
                totals.protein += m.protein;
                totals.fat += m.fat;
                totals.servings += m.servings;
            });
        });
        $('#calories').val(round2(totals.calories));
        $('#carbs').val(round2(totals.carbs));
        $('#protein').val(round2(totals.protein));
        $('#fat').val(round2(totals.fat));
        $('#servings').val(round2(totals.servings));
    }

    function renderMeals() {
        var html = '';
        mealsState.forEach(function (meal, mi) {
            html += '<div class="meal-card" data-meal-index="'+mi+'">';
            html += '<div class="d-flex align-items-center gap-2 mb-3">';
            html += '<input type="text" class="form-control meal-name-input" value="'+ $('<div>').text(meal.name || '').html() +'" placeholder="{{ __('message.meal_name') }}">';
            html += '<button type="button" class="btn btn-sm btn-outline-primary open-food-drawer" data-meal="'+mi+'">{{ __('message.open_food_gallery') }}</button>';
            if (mealsState.length > 1) {
                html += '<button type="button" class="btn btn-sm btn-outline-danger remove-meal" data-meal="'+mi+'">{{ __('message.remove_meal') }}</button>';
            }
            html += '</div>';
            html += '<div class="meal-dropzone" data-meal="'+mi+'">{{ __('message.drop_food_here') }}</div>';
            html += '<div class="meal-foods">';
            (meal.foods || []).forEach(function (f, fi) {
                var m = foodMacros(f, f.grams);
                html += '<div class="meal-food-item" data-meal="'+mi+'" data-food="'+fi+'">';
                html += '<img src="'+ (f.image_url || '{{ asset('images/file.png') }}') +'" alt="">';
                html += '<div class="meta"><strong>'+ $('<div>').text(f.name || '').html() +'</strong>';
                html += '<small>C '+m.calories+' · P '+m.protein+' · F '+m.fat+' · Carb '+m.carbs+'</small></div>';
                html += '<div style="width:110px"><label class="small mb-0">{{ __('message.grams_amount') }}</label>';
                html += '<input type="number" min="1" step="0.01" class="form-control form-control-sm food-grams" value="'+ (f.grams || '') +'"></div>';
                html += '<button type="button" class="btn btn-sm btn-icon btn-danger remove-food">&times;</button>';
                html += '</div>';
            });
            html += '</div></div>';
        });
        $('#meals_container').html(html);
        syncHiddenInputs();
        recalculateTotals();
    }

    function syncHiddenInputs() {
        var html = '';
        mealsState.forEach(function (meal, mi) {
            html += '<input type="hidden" name="meals['+mi+'][name]" value="'+ $('<div>').text(meal.name || '').html() +'">';
            (meal.foods || []).forEach(function (f, fi) {
                html += '<input type="hidden" name="meals['+mi+'][foods]['+fi+'][food_id]" value="'+ (f.food_id || f.id || '') +'">';
                html += '<input type="hidden" name="meals['+mi+'][foods]['+fi+'][grams]" value="'+ (f.grams || 0) +'">';
            });
        });
        $('#meals_hidden').html(html);
    }

    function addFoodToMeal(mealIndex, food, grams) {
        if (mealIndex === null || mealIndex === undefined) return;
        mealsState[mealIndex].foods = mealsState[mealIndex].foods || [];
        mealsState[mealIndex].foods.push({
            food_id: food.id,
            name: food.name,
            image_url: food.image_url,
            calories: food.calories,
            carbs: food.carbs,
            protein: food.protein,
            fat: food.fat,
            servings: food.servings,
            grams: grams || food.servings || 100
        });
        renderMeals();
    }

    function openDrawer(mealIndex) {
        activeMealIndex = mealIndex;
        $('#fg_drawer_overlay, #fg_drawer').addClass('open');
        if (!foodsLoaded) loadFoods();
    }
    function closeDrawer() {
        $('#fg_drawer_overlay, #fg_drawer').removeClass('open');
        activeMealIndex = null;
    }

    function loadFoods() {
        var $list = $('#fg_drawer_list');
        $list.html('<div class="text-center text-muted py-4">...</div>');
        $.getJSON(listUrl).done(function (res) {
            foodsLoaded = true;
            var items = (res && res.data) ? res.data : [];
            if (!items.length) {
                $list.html('<div class="text-center text-muted py-4">{{ __('message.no_foods_yet') }}</div>');
                return;
            }
            var html = '';
            items.forEach(function (f) {
                foodsCache[f.id] = f;
                html += '<div class="fg-drawer-item" draggable="true" data-id="'+f.id+'">';
                html += '<img src="'+ (f.image_url || '') +'" alt="" draggable="false">';
                html += '<p class="name">'+ $('<div>').text(f.name || '').html() +'</p>';
                html += '<div class="stats">C '+f.calories+' · P '+f.protein+' · F '+f.fat+' · Carb '+f.carbs+' · '+f.servings+'g</div>';
                html += '</div>';
            });
            $list.html(html);
        });
    }

    $(document).ready(function () {
        renderMeals();

        $('#add_meal_btn').on('click', function () {
            mealsState.push({ name: '{{ __('message.meal') }} ' + (mealsState.length + 1), foods: [] });
            renderMeals();
        });

        $(document).on('input', '.meal-name-input', function () {
            var mi = $(this).closest('.meal-card').data('meal-index');
            mealsState[mi].name = $(this).val();
            syncHiddenInputs();
        });

        $(document).on('click', '.remove-meal', function () {
            var mi = $(this).data('meal');
            if (mealsState.length <= 1) return;
            mealsState.splice(mi, 1);
            renderMeals();
        });

        $(document).on('click', '.open-food-drawer', function (e) {
            e.preventDefault();
            openDrawer($(this).data('meal'));
        });

        $(document).on('click', '.meal-dropzone', function () {
            openDrawer($(this).data('meal'));
        });

        $(document).on('input', '.food-grams', function () {
            var $item = $(this).closest('.meal-food-item');
            var mi = $item.data('meal');
            var fi = $item.data('food');
            mealsState[mi].foods[fi].grams = parseFloat($(this).val()) || 0;
            var m = foodMacros(mealsState[mi].foods[fi], mealsState[mi].foods[fi].grams);
            $item.find('small').text('C '+m.calories+' · P '+m.protein+' · F '+m.fat+' · Carb '+m.carbs);
            syncHiddenInputs();
            recalculateTotals();
        });

        $(document).on('click', '.remove-food', function () {
            var $item = $(this).closest('.meal-food-item');
            var mi = $item.data('meal');
            var fi = $item.data('food');
            mealsState[mi].foods.splice(fi, 1);
            renderMeals();
        });

        $('#fg_close_drawer, #fg_drawer_overlay').on('click', closeDrawer);

        $(document).on('click', '.fg-drawer-item', function () {
            var food = foodsCache[$(this).data('id')];
            if (!food || activeMealIndex === null) return;
            var grams = prompt('{{ __('message.grams_amount') }}', food.servings || 100);
            if (grams === null) return;
            addFoodToMeal(activeMealIndex, food, parseFloat(grams) || food.servings || 100);
            closeDrawer();
        });

        $(document).on('dragstart', '.fg-drawer-item', function (e) {
            var food = foodsCache[$(this).data('id')];
            draggedFood = food || null;
            $('body').addClass('fg-dragging');
            if (e.originalEvent.dataTransfer) {
                e.originalEvent.dataTransfer.effectAllowed = 'copy';
                e.originalEvent.dataTransfer.setData('text/plain', String(food ? food.id : ''));
            }
        });

        $(document).on('dragend', '.fg-drawer-item', function () {
            draggedFood = null;
            $('body').removeClass('fg-dragging');
            $('.meal-dropzone').removeClass('is-dragover');
        });

        $(document).on('dragenter dragover', '.meal-dropzone', function (e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).addClass('is-dragover');
            if (e.originalEvent.dataTransfer) e.originalEvent.dataTransfer.dropEffect = 'copy';
        });

        $(document).on('dragleave', '.meal-dropzone', function (e) {
            if (!this.contains(e.relatedTarget)) $(this).removeClass('is-dragover');
        });

        $(document).on('drop', '.meal-dropzone', function (e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).removeClass('is-dragover');
            var mealIndex = $(this).data('meal');
            var food = draggedFood;
            if (!food) {
                var fid = e.originalEvent.dataTransfer.getData('text/plain');
                food = foodsCache[fid] || null;
            }
            if (!food || !food.id) return;
            var grams = prompt('{{ __('message.grams_amount') }}', food.servings || 100);
            if (grams === null) return;
            addFoodToMeal(mealIndex, food, parseFloat(grams) || food.servings || 100);
            closeDrawer();
            draggedFood = null;
            $('body').removeClass('fg-dragging');
        });
    });
})(jQuery);
</script>
@endpush

<x-app-layout :assets="$assets ?? []">
    <div>
        @if(isset($id))
            {{ html()->modelForm($data, 'PATCH', route('diet.update', $id))->open() }}
        @else
            {{ html()->form('POST', route('diet.store'))->open() }}
            @if(isset($data) && !isset($id))
                {{-- duplicate prefill --}}
            @endif
        @endif

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">{{ $pageTitle }}</h4>
                        </div>
                        <div class="card-action">
                            <a href="{{ route('diet.index') }}" class="btn btn-sm btn-primary">{{ __('message.back') }}</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.title').' <span class="text-danger">*</span>', 'title')->class('form-control-label') }}
                                {{ html()->text('title', old('title', isset($data) ? $data->title : null))->placeholder(__('message.title'))->class('form-control')->attribute('required', 'required') }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.user'))->class('form-control-label') }}
                                {{ html()->select('user_id', $selectedUser ? [$selectedUser->id => $selectedUser->display_name] : [], old('user_id', $selectedUser->id ?? null))
                                    ->class('select2js form-group')
                                    ->attribute('data-placeholder', __('message.select_name', ['select' => __('message.user')]))
                                    ->attribute('data-ajax--url', route('ajax-list', ['type' => 'user']))
                                }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.categorydiet').' <small class="text-muted">('. __('message.optional') .')</small>')->class('form-control-label') }}
                                {{ html()->select('categorydiet_id', (isset($data) && $data->categorydiet) ? [$data->categorydiet->id => $data->categorydiet->title] : [], old('categorydiet_id', isset($data) ? $data->categorydiet_id : null))
                                    ->class('select2js form-group categorydiet')
                                    ->attribute('data-placeholder', __('message.select_name', ['select' => __('message.categorydiet')]))
                                    ->attribute('data-ajax--url', route('ajax-list', ['type' => 'categorydiet']))
                                }}
                            </div>

                            <div class="form-group col-md-3">
                                {{ html()->label(__('message.calories').' <small class="text-muted">('. __('message.auto_calculated') .')</small>', 'calories')->class('form-control-label') }}
                                {{ html()->text('calories', old('calories', isset($data) ? $data->calories : 0))->id('calories')->class('form-control diet-macro-input')->attribute('readonly', 'readonly') }}
                            </div>
                            <div class="form-group col-md-3">
                                {{ html()->label(__('message.carbs'), 'carbs')->class('form-control-label') }}
                                {{ html()->text('carbs', old('carbs', isset($data) ? $data->carbs : 0))->id('carbs')->class('form-control diet-macro-input')->attribute('readonly', 'readonly') }}
                            </div>
                            <div class="form-group col-md-3">
                                {{ html()->label(__('message.protein'), 'protein')->class('form-control-label') }}
                                {{ html()->text('protein', old('protein', isset($data) ? $data->protein : 0))->id('protein')->class('form-control diet-macro-input')->attribute('readonly', 'readonly') }}
                            </div>
                            <div class="form-group col-md-3">
                                {{ html()->label(__('message.fat'), 'fat')->class('form-control-label') }}
                                {{ html()->text('fat', old('fat', isset($data) ? $data->fat : 0))->id('fat')->class('form-control diet-macro-input')->attribute('readonly', 'readonly') }}
                            </div>

                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.servings'), 'servings')->class('form-control-label') }}
                                {{ html()->text('servings', old('servings', isset($data) ? $data->servings : 0))->id('servings')->class('form-control diet-macro-input')->attribute('readonly', 'readonly') }}
                            </div>
                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.diet_days').' <span class="text-danger">*</span>', 'total_time')->class('form-control-label') }}
                                {{ html()->number('total_time', old('total_time', isset($data) ? $data->total_time : null))->placeholder(__('message.days'))->class('form-control')->attribute('required', 'required')->attribute('min', 1) }}
                            </div>
                            <div class="form-group col-md-4">
                                {{ html()->label(__('message.status').' <span class="text-danger">*</span>', 'status')->class('form-control-label') }}
                                {{ html()->select('status', ['active' => __('message.active'), 'inactive' => __('message.inactive')], old('status', isset($data) ? $data->status : 'active'))->class('form-control select2js')->attribute('required', 'required') }}
                            </div>

                            {{ html()->hidden('is_featured', 'no') }}
                            {{ html()->hidden('visibility', 'private') }}
                            {{ html()->hidden('is_premium', 0) }}
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">{{ __('message.meal') }}</h5>
                            <button type="button" class="btn btn-sm btn-primary" id="add_meal_btn">{{ __('message.add_meal') }}</button>
                        </div>
                        <div id="meals_container"></div>
                        <div id="meals_hidden"></div>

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

    <div class="fg-drawer-overlay" id="fg_drawer_overlay"></div>
    <aside class="fg-drawer" id="fg_drawer">
        <div class="fg-drawer-header">
            <h5 class="mb-0">{{ __('message.food_gallery') }}</h5>
            <button type="button" class="btn btn-sm btn-light" id="fg_close_drawer">&times;</button>
        </div>
        <div class="fg-drawer-body" id="fg_drawer_list"></div>
    </aside>
</x-app-layout>
