<x-app-layout :assets="[]">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="header-title">
                        <h4 class="card-title mb-0">{{ $pageTitle }}</h4>
                    </div>
                </div>
                <div class="card-body text-center py-5">
                    <p class="text-muted mb-2">{{ __('message.section_coming_soon') }}</p>
                    <p class="small text-muted mb-0">{{ __('message.section_coming_soon_hint') }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
