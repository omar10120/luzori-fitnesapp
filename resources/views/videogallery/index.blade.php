@push('scripts')
    {{ $dataTable->scripts() }}
<script>
(function ($) {
    function captureFirstFrame(file, previewImg, thumbInput, callback) {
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
                    if (blob) {
                        var thumbFile = new File([blob], 'thumbnail.jpg', { type: 'image/jpeg' });
                        var dt = new DataTransfer();
                        dt.items.add(thumbFile);
                        thumbInput.files = dt.files;
                        if (previewImg) {
                            previewImg.attr('src', URL.createObjectURL(blob)).closest('.vg-preview').removeClass('d-none');
                        }
                    }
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
        captureFirstFrame(file, $('#vg_thumb_preview'), document.getElementById('gallery_thumbnail_input'), function () {
            $btn.prop('disabled', false);
        });
    });

    $('#edit_gallery_video_input').on('change', function () {
        var file = this.files && this.files[0];
        if (!file) return;
        captureFirstFrame(file, $('#vg_edit_thumb_preview'), document.getElementById('edit_gallery_thumbnail_input'), function () {});
    });

    function setMulti($el, values) {
        $el.val((values || []).map(String)).trigger('change');
    }

    $('#videoGalleryEditModal').on('show.bs.modal', function (e) {
        var btn = $(e.relatedTarget);
        var id = btn.data('id');
        var form = $('#videoGalleryEditForm');
        form.attr('action', @json(route('videogallery.update', ['videogallery' => 0])).replace(/\/0$/, '/' + id));
        form.find('[name="name"]').val(btn.data('name') || '');
        setMulti(form.find('[name="equipment_ids[]"]'), btn.data('tools'));
        setMulti(form.find('[name="bodypart_ids[]"]'), btn.data('muscles'));
        setMulti(form.find('[name="workout_type_ids[]"]'), btn.data('types'));
        setMulti(form.find('[name="injury_ids[]"]'), btn.data('injuries'));
        setMulti(form.find('[name="joint_ids[]"]'), btn.data('joints'));
        var thumb = btn.data('thumb');
        if (thumb) {
            $('#vg_edit_thumb_preview').attr('src', thumb).closest('.vg-preview').removeClass('d-none');
        } else {
            $('#vg_edit_thumb_preview').closest('.vg-preview').addClass('d-none');
        }
        $('#edit_gallery_video_input').val('');
        $('#edit_gallery_thumbnail_input').val('');
    });
})(jQuery);
</script>
@endpush

<x-app-layout :assets="$assets ?? []">
<div>
   <div class="row">
      <div class="col-sm-12">
         <div class="card">
            <div class="card-header d-flex justify-content-between">
               <div class="header-title">
                  <h4 class="card-title">{{ $pageTitle ?? 'List'}}</h4>
               </div>
                <div class="card-action">
                    {!! $headerAction ?? '' !!}
                </div>
            </div>
            <div class="card-body px-0">
               @if(isset($include_filter_file))
                  <div class="ps-xxl-4 pe-xxl-4">
                     {!! $include_filter_file !!}
                  </div>
               @endif
               <div class="table-responsive px-0">
                    {{ $dataTable->table(['class' => 'table table-striped w-100'],true) }}
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

@if($auth_user->can('videogallery-add'))
<div class="modal fade" id="videoGalleryUploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form action="{{ route('videogallery.store') }}" method="POST" enctype="multipart/form-data" id="videoGalleryUploadForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('message.add_form_title', ['form' => __('message.exercise_videos')]) }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-control-label">{{ __('message.name') }}</label>
                        <input type="text" name="name" class="form-control" placeholder="{{ __('message.video_name') }}">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-control-label">{{ __('message.tools') }}</label>
                            <select name="equipment_ids[]" class="form-control select2js" multiple data-placeholder="{{ __('message.select_tools') }}">
                                @foreach($tools as $id => $title)
                                    <option value="{{ $id }}">{{ $title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-control-label">{{ __('message.muscles') }}</label>
                            <select name="bodypart_ids[]" class="form-control select2js" multiple data-placeholder="{{ __('message.select_muscles') }}">
                                @foreach($muscles as $id => $title)
                                    <option value="{{ $id }}">{{ $title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-control-label">{{ __('message.exercise_types') }}</label>
                            <select name="workout_type_ids[]" class="form-control select2js" multiple>
                                @foreach($types as $id => $title)
                                    <option value="{{ $id }}">{{ $title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-control-label">{{ __('message.injures') }}</label>
                            <select name="injury_ids[]" class="form-control select2js" multiple>
                                @foreach($injuries as $id => $title)
                                    <option value="{{ $id }}">{{ $title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-control-label">{{ __('message.exercise_joints') }}</label>
                            <select name="joint_ids[]" class="form-control select2js" multiple>
                                @foreach($joints ?? [] as $id => $title)
                                    <option value="{{ $id }}">{{ $title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-control-label">{{ __('message.video') }} <span class="text-danger">*</span></label>
                        <input type="file" name="gallery_video" id="gallery_video_input" class="form-control" accept="video/*" required>
                        <input type="file" name="thumbnail" id="gallery_thumbnail_input" class="d-none" accept="image/*">
                        <small class="text-muted d-block mt-1">{{ __('message.video_first_frame_hint') }}</small>
                        <div class="mt-3 d-none vg-preview">
                            <img id="vg_thumb_preview" src="" alt="preview" class="img-fluid rounded" style="max-height:160px;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('message.cancel') }}</button>
                    <button type="submit" class="btn btn-dark" id="vg_submit_btn">{{ __('message.save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@if($auth_user->can('videogallery-edit'))
<div class="modal fade" id="videoGalleryEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data" id="videoGalleryEditForm">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('message.update_form_title', ['form' => __('message.exercise_videos')]) }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-control-label">{{ __('message.name') }}</label>
                        <input type="text" name="name" class="form-control" placeholder="{{ __('message.video_name') }}">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-control-label">{{ __('message.tools') }}</label>
                            <select name="equipment_ids[]" class="form-control select2js" multiple>
                                @foreach($tools as $id => $title)
                                    <option value="{{ $id }}">{{ $title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-control-label">{{ __('message.muscles') }}</label>
                            <select name="bodypart_ids[]" class="form-control select2js" multiple>
                                @foreach($muscles as $id => $title)
                                    <option value="{{ $id }}">{{ $title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-control-label">{{ __('message.exercise_types') }}</label>
                            <select name="workout_type_ids[]" class="form-control select2js" multiple>
                                @foreach($types as $id => $title)
                                    <option value="{{ $id }}">{{ $title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-control-label">{{ __('message.injures') }}</label>
                            <select name="injury_ids[]" class="form-control select2js" multiple>
                                @foreach($injuries as $id => $title)
                                    <option value="{{ $id }}">{{ $title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-control-label">{{ __('message.exercise_joints') }}</label>
                            <select name="joint_ids[]" class="form-control select2js" multiple>
                                @foreach($joints ?? [] as $id => $title)
                                    <option value="{{ $id }}">{{ $title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-control-label">{{ __('message.video') }}</label>
                        <input type="file" name="gallery_video" id="edit_gallery_video_input" class="form-control" accept="video/*">
                        <input type="file" name="thumbnail" id="edit_gallery_thumbnail_input" class="d-none" accept="image/*">
                        <small class="text-muted d-block mt-1">{{ __('message.video_first_frame_hint') }}</small>
                        <div class="mt-3 d-none vg-preview">
                            <img id="vg_edit_thumb_preview" src="" alt="preview" class="img-fluid rounded" style="max-height:160px;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('message.cancel') }}</button>
                    <button type="submit" class="btn btn-dark">{{ __('message.save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
</x-app-layout>
