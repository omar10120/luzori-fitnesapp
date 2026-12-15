@php $mode = $mode ?? 'illustration'; @endphp
<div class="text-center py-5">
    @if($mode === 'oops')
        <div class="display-6 fw-bold text-dark mb-2" style="letter-spacing:.02em">{{ __('message.oops_no_data') }}</div>
    @else
        <div class="mx-auto mb-3" style="max-width:220px;opacity:.95">
            <svg viewBox="0 0 240 180" xmlns="http://www.w3.org/2000/svg" width="100%">
                <rect x="110" y="30" width="90" height="120" rx="10" fill="#EEF2FF"/>
                <rect x="122" y="48" width="66" height="10" rx="4" fill="#CBD5E1"/>
                <rect x="122" y="68" width="50" height="10" rx="4" fill="#CBD5E1"/>
                <rect x="122" y="88" width="58" height="10" rx="4" fill="#CBD5E1"/>
                <circle cx="132" cy="73" r="6" fill="#14B8A6"/>
                <circle cx="70" cy="110" r="28" fill="#7C3AED"/>
                <rect x="55" y="135" width="30" height="28" rx="8" fill="#4C1D95"/>
                <rect x="40" y="70" width="70" height="14" rx="4" transform="rotate(-25 40 70)" fill="#FACC15"/>
                <circle cx="95" cy="58" r="8" fill="#FDE68A"/>
            </svg>
        </div>
        <div class="fw-semibold fs-5 text-dark">{{ __('message.there_is_no_data_here') }}</div>
    @endif
</div>
