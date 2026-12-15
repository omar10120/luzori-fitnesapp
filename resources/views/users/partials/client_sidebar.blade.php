@php
    $current = $type ?? 'detail';
    $overviewKeys = ['detail', 'files', 'gallery'];
    $habitsKeys = ['habits'];
    $medicalKeys = ['medical', 'medical-case', 'injuries'];
    $healthKeys = ['health-tracking', 'inbody', 'measurements', 'health-metrics'];
    $nutritionKeys = ['nutrition', 'diets', 'diet-builder', 'meal-gallery'];
    $workoutKeys = ['workout', 'resistance', 'fitness', 'mobility', 'weight-log'];
@endphp
<style>
    .client-profile-nav { font-size: .92rem; }
    .client-profile-nav .nav-link-item {
        display: flex; align-items: center; justify-content: space-between;
        gap: .5rem; padding: .55rem .75rem; border-radius: .65rem;
        color: #374151; text-decoration: none; margin-bottom: .2rem;
    }
    .client-profile-nav .nav-link-item:hover { background: #f3f4f6; color: #111827; }
    .client-profile-nav .nav-link-item.is-active { background: #f3f4f6; font-weight: 600; color: #111827; }
    .client-profile-nav .nav-group { margin-bottom: .25rem; border-radius: .75rem; }
    .client-profile-nav .nav-group.is-open { background: #f3f4f6; padding: .25rem; }
    .client-profile-nav .nav-group-toggle {
        display: flex; align-items: center; justify-content: space-between;
        width: 100%; border: 0; background: transparent; padding: .55rem .75rem;
        border-radius: .65rem; color: #374151; font-weight: 500; cursor: pointer;
    }
    .client-profile-nav .nav-group.is-open > .nav-group-toggle { font-weight: 600; color: #111827; }
    .client-profile-nav .nav-group-toggle .chevron {
        transition: transform .2s ease; color: #9ca3af; font-size: .75rem;
    }
    .client-profile-nav .nav-group.is-open > .nav-group-toggle .chevron { transform: rotate(180deg); }
    .client-profile-nav .nav-group-body { display: none; padding: 0 .25rem .35rem .65rem; }
    .client-profile-nav .nav-group.is-open > .nav-group-body { display: block; }
    .client-profile-nav .nav-sub-link {
        display: flex; align-items: center; gap: .45rem;
        padding: .45rem .65rem; border-radius: .55rem; color: #6b7280;
        text-decoration: none; margin-bottom: .15rem; font-size: .88rem;
    }
    .client-profile-nav .nav-sub-link:hover { background: #fff; color: #111827; }
    .client-profile-nav .nav-sub-link.is-active { background: #fff; color: #111827; font-weight: 600; box-shadow: 0 1px 2px rgba(0,0,0,.04); }
    .client-profile-nav .badge-new { background: #22c55e; color: #fff; font-size: .65rem; padding: .1rem .35rem; border-radius: .35rem; }
    .client-profile-nav .badge-beta { background: #f97316; color: #fff; font-size: .65rem; padding: .1rem .35rem; border-radius: .35rem; }
</style>

<nav class="client-profile-nav" id="clientProfileNav">
    <div class="nav-group {{ in_array($current, $overviewKeys, true) ? 'is-open' : '' }}" data-group="overview">
        <button type="button" class="nav-group-toggle" data-toggle-group="overview">
            <span>{{ __('message.profile_overview') }}</span>
            <span class="chevron">▾</span>
        </button>
        <div class="nav-group-body">
            <a class="nav-sub-link {{ $current === 'detail' ? 'is-active' : '' }}" href="{{ route('users.show', $data->id) }}">{{ __('message.personal_info') }}</a>
            <a class="nav-sub-link {{ $current === 'files' ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'files']) }}">{{ __('message.files') }}</a>
            <a class="nav-sub-link {{ $current === 'gallery' ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'gallery']) }}">{{ __('message.gallery') }}</a>
        </div>
    </div>

    <a class="nav-link-item {{ $current === 'observations' ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'observations']) }}">{{ __('message.observations') }}</a>
    <a class="nav-link-item {{ $current === 'challenges' ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'challenges']) }}">{{ __('message.challenges') }}</a>
    <a class="nav-link-item {{ $current === 'check-ins' ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'check-ins']) }}">{{ __('message.check_ins') }}</a>

    <div class="nav-group {{ in_array($current, $habitsKeys, true) ? 'is-open' : '' }}" data-group="habits">
        <button type="button" class="nav-group-toggle" data-toggle-group="habits">
            <span>{{ __('message.habits') }}</span>
            <span class="chevron">▾</span>
        </button>
        <div class="nav-group-body">
            <a class="nav-sub-link {{ $current === 'habits' ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'habits']) }}">{{ __('message.habits') }}</a>
        </div>
    </div>

    <div class="nav-group {{ in_array($current, $medicalKeys, true) ? 'is-open' : '' }}" data-group="medical">
        <button type="button" class="nav-group-toggle" data-toggle-group="medical">
            <span>{{ __('message.medical') }}</span>
            <span class="chevron">▾</span>
        </button>
        <div class="nav-group-body">
            <a class="nav-sub-link {{ in_array($current, ['medical-case','medical'], true) ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'medical-case']) }}">{{ __('message.medical_case') }}</a>
            <a class="nav-sub-link {{ $current === 'injuries' ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'injuries']) }}">{{ __('message.injuries') }}</a>
        </div>
    </div>

    <div class="nav-group {{ in_array($current, $healthKeys, true) ? 'is-open' : '' }}" data-group="health">
        <button type="button" class="nav-group-toggle" data-toggle-group="health">
            <span>{{ __('message.health_tracking') }}</span>
            <span class="chevron">▾</span>
        </button>
        <div class="nav-group-body">
            <a class="nav-sub-link {{ in_array($current, ['inbody','health-tracking'], true) ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'inbody']) }}">{{ __('message.inbody') }}</a>
            <a class="nav-sub-link {{ $current === 'measurements' ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'measurements']) }}">{{ __('message.measurements') }}</a>
            <a class="nav-sub-link {{ $current === 'health-metrics' ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'health-metrics']) }}">{{ __('message.health_metrics') }}</a>
        </div>
    </div>

    <div class="nav-group {{ in_array($current, $nutritionKeys, true) ? 'is-open' : '' }}" data-group="nutrition">
        <button type="button" class="nav-group-toggle" data-toggle-group="nutrition">
            <span>{{ __('message.nutrition') }}</span>
            <span class="chevron">▾</span>
        </button>
        <div class="nav-group-body">
            <a class="nav-sub-link {{ in_array($current, ['diets','nutrition'], true) ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'diets']) }}">{{ __('message.diets') }}</a>
            <a class="nav-sub-link {{ $current === 'diet-builder' ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'diet-builder']) }}">
                <span>{{ __('message.diet_builder') }}</span>
                <span class="badge-new">NEW</span>
                <span class="badge-beta">BETA</span>
            </a>
            <a class="nav-sub-link {{ $current === 'meal-gallery' ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'meal-gallery']) }}">{{ __('message.meal_gallery') }}</a>
        </div>
    </div>

    <div class="nav-group {{ in_array($current, $workoutKeys, true) ? 'is-open' : '' }}" data-group="workout">
        <button type="button" class="nav-group-toggle" data-toggle-group="workout">
            <span>{{ __('message.workout') }}</span>
            <span class="chevron">▾</span>
        </button>
        <div class="nav-group-body">
            <a class="nav-sub-link {{ in_array($current, ['resistance','workout'], true) ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'resistance']) }}">{{ __('message.resistance') }}</a>
            <a class="nav-sub-link {{ $current === 'fitness' ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'fitness']) }}">{{ __('message.fitness') }}</a>
            <a class="nav-sub-link {{ $current === 'mobility' ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'mobility']) }}">{{ __('message.mobility') }}</a>
            <a class="nav-sub-link {{ $current === 'weight-log' ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'weight-log']) }}">{{ __('message.weight_log') }}</a>
        </div>
    </div>

    <a class="nav-link-item {{ $current === 'subscription' ? 'is-active' : '' }}" href="{{ route('users.show', [$data->id, 'subscription']) }}">{{ __('message.finance') }}</a>
</nav>

<script>
(function () {
    var nav = document.getElementById('clientProfileNav');
    if (!nav) return;
    nav.querySelectorAll('[data-toggle-group]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            var key = btn.getAttribute('data-toggle-group');
            var group = nav.querySelector('.nav-group[data-group="' + key + '"]');
            if (!group) return;
            var willOpen = !group.classList.contains('is-open');
            // Accordion: close siblings optionally keep multiple open for UX like FitXpert — allow multiple
            group.classList.toggle('is-open', willOpen);
        });
    });
})();
</script>
