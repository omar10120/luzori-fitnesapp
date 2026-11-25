@push('styles')
<style>
    .vg-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 1.25rem;
    }
    .vg-card {
        background: var(--bs-body-bg, #fff);
        border: 1px solid rgba(0,0,0,.08);
        border-radius: 12px;
        overflow: hidden;
        transition: transform .2s ease, box-shadow .2s ease;
    }
    .vg-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,.08);
    }
    .vg-thumb {
        position: relative;
        aspect-ratio: 16/9;
        background: #111;
        overflow: hidden;
    }
    .vg-thumb img,
    .vg-thumb video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .vg-thumb .play-badge {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(0,0,0,.25);
        opacity: 0;
        transition: opacity .2s;
        pointer-events: none;
    }
    .vg-card:hover .play-badge { opacity: 1; }
    .vg-body {
        padding: .85rem 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
    }
    .vg-name {
        font-weight: 600;
        font-size: .9rem;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .vg-empty {
        text-align: center;
        padding: 4rem 1rem;
        color: #888;
    }
</style>
@endpush

@push('scripts')
<script>
(function ($) {
    function captureFirstFrame(file, callback) {
        var url = URL.createObjectURL(file);
        var video = document.createElement('video');
        video.muted = true;
        video.playsInline = true;
        video.preload = 'auto';
        video.src = url;

        video.addEventListener('loadeddata', function () {
            try {
                video.currentTime = Math.min(0.1, (video.duration || 1) * 0.01);
            } catch (e) {
                callback(null);
            }
        });

        video.addEventListener('seeked', function () {
            try {
                var canvas = document.createElement('canvas');
                canvas.width = video.videoWidth || 640;
                canvas.height = video.videoHeight || 360;
                var ctx = canvas.getContext('2d');
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                canvas.toBlob(function (blob) {
                    URL.revokeObjectURL(url);
                    callback(blob);
                }, 'image/jpeg', 0.85);
            } catch (e) {
                URL.revokeObjectURL(url);
                callback(null);
            }
        });

        video.addEventListener('error', function () {
            URL.revokeObjectURL(url);
            callback(null);
        });
    }

    $('#gallery_video_input').on('change', function () {
        var file = this.files && this.files[0];
        if (!file) return;

        var $btn = $('#vg_submit_btn').prop('disabled', true);
        captureFirstFrame(file, function (blob) {
            $btn.prop('disabled', false);
            if (!blob) return;

            var thumbFile = new File([blob], 'thumbnail.jpg', { type: 'image/jpeg' });
            var dt = new DataTransfer();
            dt.items.add(thumbFile);
            document.getElementById('gallery_thumbnail_input').files = dt.files;

            var previewUrl = URL.createObjectURL(blob);
            $('#vg_thumb_preview').attr('src', previewUrl);
            $('#vg_preview_wrap').removeClass('d-none');
        });
    });
})(jQuery);
</script>
@endpush

<x-app-layout :assets="$assets ?? []">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="header-title">
                        <h4 class="card-title mb-0">{{ $pageTitle }}</h4>
                    </div>
                    <div class="card-action">
                        {!! $headerAction !!}
                    </div>
                </div>
                <div class="card-body">
                    @if($videos->count())
                        <div class="vg-grid">
                            @foreach($videos as $video)
                                @php
                                    $thumb = $video->thumbnail_url;
                                    $videoUrl = $video->video_url;
                                    $displayName = $video->name ?: (__('message.video') . ' #' . $video->id);
                                @endphp
                                <div class="vg-card" data-id="{{ $video->id }}">
                                    <div class="vg-thumb">
                                        @if(getMediaFileExit($video, 'gallery_thumbnail'))
                                            <img src="{{ $thumb }}" alt="{{ $displayName }}">
                                        @elseif($videoUrl)
                                            <video src="{{ $videoUrl }}#t=0.1" muted preload="metadata" playsinline></video>
                                        @else
                                            <img src="{{ asset('images/file.png') }}" alt="{{ $displayName }}">
                                        @endif
                                        <div class="play-badge">
                                            <svg width="40" height="40" viewBox="0 0 24 24" fill="white">
                                                <circle cx="12" cy="12" r="10" fill="rgba(0,0,0,.45)"/>
                                                <path d="M10 8l6 4-6 4V8z" fill="white"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="vg-body">
                                        <p class="vg-name" title="{{ $displayName }}">{{ $displayName }}</p>
                                        @if($auth_user->can('videogallery-delete'))
                                            {{ html()->form('POST', route('videogallery.destroy', $video->id))->attribute('data--submit', 'videogallery-delete'.$video->id)->open() }}
                                            {{ html()->hidden('_method', 'DELETE') }}
                                            <a class="btn btn-sm btn-icon btn-danger" href="javascript:void(0)"
                                                data-bs-toggle="tooltip"
                                                data--submit="videogallery-delete{{ $video->id }}"
                                                data--confirmation="true"
                                                data-title="{{ __('message.delete_form_title', ['form' => __('message.video')]) }}"
                                                title="{{ __('message.delete_form_title', ['form' => __('message.video')]) }}"
                                                data-message="{{ __('message.delete_msg') }}">
                                                <span class="btn-inner">
                                                    <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                                        <path d="M19.3248 9.46826C19.3248 9.46826 18.7818 16.2033 18.4668 19.0403C18.3168 20.3953 17.4798 21.1893 16.1088 21.2143C13.4998 21.2613 10.8878 21.2643 8.27979 21.2093C6.96079 21.1823 6.13779 20.3783 5.99079 19.0473C5.67379 16.1853 5.13379 9.46826 5.13379 9.46826" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M20.708 6.23975H3.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M17.4406 6.23973C16.6556 6.23973 15.9796 5.68473 15.8256 4.91573L15.5826 3.69973C15.4326 3.13873 14.9246 2.75073 14.3456 2.75073H10.1126C9.53358 2.75073 9.02558 3.13873 8.87558 3.69973L8.63258 4.91573C8.47858 5.68473 7.80258 6.23973 7.01758 6.23973" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg>
                                                </span>
                                            </a>
                                            {{ html()->form()->close() }}
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="vg-empty">
                            <p class="mb-3">{{ __('message.no_videos_yet') }}</p>
                            @if($auth_user->can('videogallery-add'))
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#videoGalleryUploadModal">
                                    {{ __('message.add_form_title', ['form' => __('message.video')]) }}
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($auth_user->can('videogallery-add'))
    <div class="modal fade" id="videoGalleryUploadModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('videogallery.store') }}" method="POST" enctype="multipart/form-data" id="videoGalleryUploadForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">{{ __('message.add_form_title', ['form' => __('message.video')]) }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group mb-3">
                            <label class="form-control-label">{{ __('message.video_name') }} <small class="text-muted">({{ __('message.optional') }})</small></label>
                            <input type="text" name="name" class="form-control" placeholder="{{ __('message.video_name') }}">
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-control-label">{{ __('message.video') }} <span class="text-danger">*</span></label>
                            <input type="file" name="gallery_video" id="gallery_video_input" class="form-control" accept="video/*" required>
                            <input type="file" name="thumbnail" id="gallery_thumbnail_input" class="d-none" accept="image/*">
                            <small class="text-muted d-block mt-1">{{ __('message.video_first_frame_hint') }}</small>
                            <div id="vg_preview_wrap" class="mt-3 d-none">
                                <img id="vg_thumb_preview" src="" alt="preview" class="img-fluid rounded" style="max-height:160px;">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('message.cancel') }}</button>
                        <button type="submit" class="btn btn-primary" id="vg_submit_btn">{{ __('message.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</x-app-layout>
