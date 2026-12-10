<?php

namespace App\Http\Controllers;

use App\Helpers\AuthHelper;
use App\Http\Requests\VideoGalleryRequest;
use App\Models\VideoGallery;
use Illuminate\Http\Request;

class VideoGalleryController extends Controller
{
    public function index()
    {
        $pageTitle = __('message.video_gallery');
        $auth_user = AuthHelper::authSession();

        if (!$auth_user->can('videogallery-list')) {
            return back()->withErrors(__('message.permission_denied_for_account'));
        }

        $videos = VideoGallery::latest()->get();

        $headerAction = $auth_user->can('videogallery-add')
            ? '<button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#videoGalleryUploadModal">'
                . __('message.add_form_title', ['form' => __('message.exercise')]) . '</button>'
            : '';

        return view('videogallery.index', compact('pageTitle', 'auth_user', 'videos', 'headerAction'));
    }

    public function store(VideoGalleryRequest $request)
    {
        if (!auth()->user()->can('videogallery-add')) {
            return back()->withErrors(__('message.permission_denied_for_account'));
        }

        $video = VideoGallery::create([
            'name' => $request->name,
        ]);

        if ($request->hasFile('gallery_video')) {
            storeMediaFile($video, $request->file('gallery_video'), 'gallery_video');
        }

        if ($request->hasFile('thumbnail')) {
            storeMediaFile($video, $request->file('thumbnail'), 'gallery_thumbnail');
        }

        if ($request->ajax()) {
            return response()->json([
                'status' => true,
                'message' => __('message.save_form', ['form' => __('message.exercise')]),
                'data' => [
                    'id' => $video->id,
                    'name' => $video->name,
                    'video_url' => $video->video_url,
                    'thumbnail_url' => $video->thumbnail_url,
                ],
            ]);
        }

        return redirect()
            ->route('videogallery.index')
            ->withSuccess(__('message.save_form', ['form' => __('message.exercise')]));
    }

    public function update(VideoGalleryRequest $request, $id)
    {
        if (!auth()->user()->can('videogallery-edit')) {
            return back()->withErrors(__('message.permission_denied_for_account'));
        }

        $video = VideoGallery::findOrFail($id);
        $video->update(['name' => $request->name]);

        if ($request->hasFile('gallery_video')) {
            $video->clearMediaCollection('gallery_video');
            $video->addMediaFromRequest('gallery_video')->toMediaCollection('gallery_video');
        }

        if ($request->hasFile('thumbnail')) {
            $video->clearMediaCollection('gallery_thumbnail');
            $video->addMediaFromRequest('thumbnail')->toMediaCollection('gallery_thumbnail');
        }

        return redirect()
            ->route('videogallery.index')
            ->withSuccess(__('message.update_form', ['form' => __('message.exercise')]));
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('videogallery-delete')) {
            $message = __('message.permission_denied_for_account');
            return redirect()->back()->withErrors($message);
        }

        $video = VideoGallery::findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.exercise')]);

        if ($video) {
            $video->clearMediaCollection('gallery_video');
            $video->clearMediaCollection('gallery_thumbnail');
            $video->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.exercise')]);
        }

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->with($status, $message);
    }

    public function listJson(Request $request)
    {
        $videos = VideoGallery::latest()->get()->map(function ($video) {
            return [
                'id' => $video->id,
                'name' => $video->name ?: __('message.exercise') . ' #' . $video->id,
                'video_url' => $video->video_url,
                'thumbnail_url' => $video->thumbnail_url,
            ];
        });

        return response()->json(['status' => true, 'data' => $videos]);
    }
}
