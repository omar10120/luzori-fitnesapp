<style>
    .cci-tabs { display:flex; gap:.35rem; flex-wrap:wrap; margin-bottom:1.25rem; }
    .cci-tabs a {
        display:inline-block; padding:.65rem 1.15rem; text-decoration:none; color:#6b7280;
        background:#f3f4f6; clip-path: polygon(8% 0, 100% 0, 92% 100%, 0 100%);
        font-weight:600; min-width:160px; text-align:center;
    }
    .cci-tabs a.active { background:#14B8A6; color:#fff; }
</style>
<div class="cci-tabs">
    <a href="{{ route('client-check-in.client', ['tab' => 'submitted']) }}" class="{{ ($tab ?? '') === 'submitted' ? 'active' : '' }}">{{ __('message.submitted_check_ins') }}</a>
    <a href="{{ route('client-check-in.client', ['tab' => 'upcoming']) }}" class="{{ ($tab ?? '') === 'upcoming' ? 'active' : '' }}">{{ __('message.upcoming_check_ins') }}</a>
    <a href="{{ route('client-check-in.client', ['tab' => 'unsubmitted']) }}" class="{{ ($tab ?? '') === 'unsubmitted' ? 'active' : '' }}">{{ __('message.unsubmitted_check_ins') }}</a>
</div>
