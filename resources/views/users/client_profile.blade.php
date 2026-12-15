<x-app-layout :assets="$assets ?? []">
@push('scripts')
@isset($dataTable)
{{ $dataTable->scripts() }}
@endisset
<script>
    function getAssignList(type = ''){
        var url = "{{ route('get.assigndietlist') }}";
        if (type === 'workout') {
            url = "{{ route('get.assignworkoutlist') }}";
        }
        $.ajax({
            type: 'get',
            url: url,
            data: { user_id: "{{ $data->id }}" },
            success: function (res) {
                $('#' + type + '-data').html(res.data);
            }
        });
    }
</script>
@endpush
<div class="container-fluid client-profile-page">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ __('message.client_profile') }}: {{ $pageTitle ?? __('message.profile_overview') }} - {{ $data->display_name }} - {{ $data->id }}</h4>
    </div>
    <div class="row g-3">
        <div class="col-xl-2 col-lg-3 col-md-4">
            <div class="card border-0 shadow-sm sticky-top" style="top:1rem">
                <div class="card-body p-2">
                    @include('users.partials.client_sidebar')
                </div>
            </div>
        </div>
        <div class="col-xl-10 col-lg-9 col-md-8">
            @include('users.partials.client_header')
            @if(($type ?? 'detail') === 'detail')
                @include('users.tabs.overview')
            @elseif(($type ?? '') === 'observations')
                @include('users.tabs.observations')
            @elseif(($type ?? '') === 'check-ins')
                @include('users.tabs.checkins')
            @elseif(($type ?? '') === 'injuries')
                @include('users.tabs.injuries')
            @elseif(($type ?? '') === 'medical-case')
                @include('users.tabs.medical_case')
            @elseif(($type ?? '') === 'inbody')
                @include('users.tabs.inbody')
            @elseif(($type ?? '') === 'diets')
                @include('users.tabs.diets')
            @elseif(($type ?? '') === 'diet-builder')
                @include('users.tabs.diet_builder')
            @elseif(($type ?? '') === 'meal-gallery')
                @include('users.tabs.meal_gallery')
            @elseif(in_array(($type ?? ''), ['resistance', 'fitness', 'mobility'], true))
                @include('users.tabs.workout_plans', ['planType' => $type])
            @elseif(($type ?? '') === 'weight-log')
                @include('users.tabs.weight_log')
            @elseif(($type ?? '') === 'subscription')
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ __('message.subscription_history') }}</h5>
                        @can('subscription-add')
                            <a href="{{ route('subscription.create', ['user_id' => $data->id]) }}" class="btn btn-sm btn-dark text-warning">+ {{ __('message.add_form_title', ['form' => __('message.subscription')]) }}</a>
                        @endcan
                    </div>
                    <div class="card-body">
                        {{ $dataTable->table(['class' => 'table table-striped w-100'], true) }}
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center text-muted py-5">
                        <div class="display-6 fw-bold">{{ __('message.oops') }}</div>
                        <div>{{ __('message.no_data_yet') }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@include('partials.client-crm-modals')
<script>
    (function () {
        function copyText(t) {
            if (navigator.clipboard) {
                return navigator.clipboard.writeText(t || '');
            }
            var a = document.createElement('textarea');
            a.value = t || '';
            document.body.appendChild(a);
            a.select();
            document.execCommand('copy');
            document.body.removeChild(a);
            return Promise.resolve();
        }
        var btn = document.getElementById('copyCredentialsBtn');
        if (!btn) return;
        btn.addEventListener('click', function () {
            var selected = document.querySelector('input[name="copy_credentials_type"]:checked');
            var t = selected ? (selected.getAttribute('data-copy') || '') : '';
            copyText(t).then(function () {
                if (typeof Toastify !== 'undefined') {
                    Toastify({ text: @json(__('message.copied')), duration: 2000 }).showToast();
                }
                var modalEl = document.getElementById('copyCredentialsModal');
                if (modalEl && typeof bootstrap !== 'undefined') {
                    var inst = bootstrap.Modal.getInstance(modalEl);
                    if (inst) inst.hide();
                }
            });
        });
    })();
</script>
</x-app-layout>
