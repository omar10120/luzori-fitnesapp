@push('styles')
<style>
    .fg-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 1.25rem;
    }
    .fg-card {
        background: #fff;
        border: 1px solid rgba(0,0,0,.08);
        border-radius: 12px;
        overflow: hidden;
    }
    .fg-thumb {
        aspect-ratio: 16/10;
        background: #f3f3f3;
        overflow: hidden;
    }
    .fg-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .fg-body { padding: .9rem 1rem; }
    .fg-name { font-weight: 700; margin: 0 0 .5rem; }
    .fg-meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: .35rem .75rem;
        font-size: .8rem;
        color: #666;
        margin-bottom: .75rem;
    }
    .fg-empty { text-align: center; padding: 4rem 1rem; color: #888; }
</style>
@endpush

<x-app-layout :assets="$assets ?? []">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="header-title">
                        <h4 class="card-title mb-0">{{ $pageTitle }}</h4>
                    </div>
                    <div class="card-action">{!! $headerAction !!}</div>
                </div>
                <div class="card-body">
                    @if($foods->count())
                        <div class="fg-grid">
                            @foreach($foods as $food)
                                <div class="fg-card">
                                    <div class="fg-thumb">
                                        <img src="{{ $food->image_url }}" alt="{{ $food->name }}">
                                    </div>
                                    <div class="fg-body">
                                        <p class="fg-name">{{ $food->name }}</p>
                                        <div class="fg-meta">
                                            <span>{{ __('message.calories') }}: {{ $food->calories }}</span>
                                            <span>{{ __('message.carbs') }}: {{ $food->carbs }}</span>
                                            <span>{{ __('message.protein') }}: {{ $food->protein }}</span>
                                            <span>{{ __('message.fat') }}: {{ $food->fat }}</span>
                                            <span>{{ __('message.servings') }}: {{ $food->servings }}g</span>
                                        </div>
                                        @if($auth_user->can('foodgallery-delete'))
                                            {{ html()->form('POST', route('foodgallery.destroy', $food->id))->attribute('data--submit', 'food-delete'.$food->id)->open() }}
                                            {{ html()->hidden('_method', 'DELETE') }}
                                            <a class="btn btn-sm btn-danger" href="javascript:void(0)"
                                                data--submit="food-delete{{ $food->id }}"
                                                data--confirmation="true"
                                                data-title="{{ __('message.delete_form_title', ['form' => __('message.food')]) }}"
                                                data-message="{{ __('message.delete_msg') }}">
                                                {{ __('message.delete') }}
                                            </a>
                                            {{ html()->form()->close() }}
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="fg-empty">
                            <p class="mb-3">{{ __('message.no_foods_yet') }}</p>
                            @if($auth_user->can('foodgallery-add'))
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#foodUploadModal">
                                    {{ __('message.add_form_title', ['form' => __('message.food')]) }}
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($auth_user->can('foodgallery-add'))
    <div class="modal fade" id="foodUploadModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route('foodgallery.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">{{ __('message.add_form_title', ['form' => __('message.food')]) }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-md-6 mb-3">
                                <label class="form-control-label">{{ __('message.name') }} <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="form-group col-md-6 mb-3">
                                <label class="form-control-label">{{ __('message.image') }}</label>
                                <input type="file" name="food_image" class="form-control" accept="image/*">
                            </div>
                            <div class="form-group col-md-4 mb-3">
                                <label class="form-control-label">{{ __('message.calories') }} <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="calories" class="form-control" required>
                            </div>
                            <div class="form-group col-md-4 mb-3">
                                <label class="form-control-label">{{ __('message.carbs') }} ({{ __('message.grams') }}) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="carbs" class="form-control" required>
                            </div>
                            <div class="form-group col-md-4 mb-3">
                                <label class="form-control-label">{{ __('message.protein') }} ({{ __('message.grams') }}) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="protein" class="form-control" required>
                            </div>
                            <div class="form-group col-md-4 mb-3">
                                <label class="form-control-label">{{ __('message.fat') }} ({{ __('message.grams') }}) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="fat" class="form-control" required>
                            </div>
                            <div class="form-group col-md-4 mb-3">
                                <label class="form-control-label">{{ __('message.servings') }} (g) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0.01" name="servings" class="form-control" value="100" required>
                                <small class="text-muted">{{ __('message.food_serving_hint') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('message.cancel') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('message.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</x-app-layout>
