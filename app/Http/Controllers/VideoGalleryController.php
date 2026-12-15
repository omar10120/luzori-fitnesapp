<?php

namespace App\Http\Controllers;

use App\DataTables\VideoGalleryDataTable;
use App\Helpers\AuthHelper;
use App\Http\Requests\VideoGalleryRequest;
use App\Models\BodyPart;
use App\Models\Equipment;
use App\Models\ExerciseJoint;
use App\Models\Injure;
use App\Models\VideoGallery;
use App\Models\WorkoutType;
use Illuminate\Http\Request;

class VideoGalleryController extends Controller
{
    public function index(VideoGalleryDataTable $dataTable)
    {
        $pageTitle = __('message.exercise_videos');
        $auth_user = AuthHelper::authSession();

        if (!$auth_user->can('videogallery-list')) {
            return back()->withErrors(__('message.permission_denied_for_account'));
        }

        $assets = ['data-table'];
        $headerAction = $auth_user->can('videogallery-add')
            ? '<button type="button" class="btn btn-sm btn-dark" data-bs-toggle="modal" data-bs-target="#videoGalleryUploadModal">+ '
                .__('message.create').'</button>'
            : '';

        $tools = Equipment::orderBy('name_en')->get()->mapWithKeys(fn ($e) => [$e->id => $e->display_name]);
        $muscles = BodyPart::orderBy('name_en')->get()->mapWithKeys(fn ($b) => [$b->id => $b->display_name]);
        $types = WorkoutType::orderBy('name_en')->get()->mapWithKeys(fn ($t) => [$t->id => $t->display_name]);
        $injuries = Injure::active()->orderBy('name_en')->get()->mapWithKeys(fn ($i) => [$i->id => $i->display_name]);
        $joints = ExerciseJoint::active()->orderBy('name_en')->get()->mapWithKeys(fn ($j) => [$j->id => $j->display_name]);

        $include_filter_file = view('videogallery.filters', compact('tools', 'muscles'))->render();

        return $dataTable->render('videogallery.index', compact(
            'pageTitle',
            'auth_user',
            'assets',
            'headerAction',
            'include_filter_file',
            'tools',
            'muscles',
            'types',
            'injuries',
            'joints'
        ));
    }

    public function store(VideoGalleryRequest $request)
    {
        if (!auth()->user()->can('videogallery-add')) {
            return back()->withErrors(__('message.permission_denied_for_account'));
        }

        $video = VideoGallery::create([
            'name' => $request->name,
            'equipment_ids' => array_map('intval', (array) $request->input('equipment_ids', [])),
            'bodypart_ids' => array_map('intval', (array) $request->input('bodypart_ids', [])),
            'workout_type_ids' => array_map('intval', (array) $request->input('workout_type_ids', [])),
            'injury_ids' => array_map('intval', (array) $request->input('injury_ids', [])),
            'joint_ids' => array_map('intval', (array) $request->input('joint_ids', [])),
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
                'message' => __('message.save_form', ['form' => __('message.exercise_videos')]),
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
            ->withSuccess(__('message.save_form', ['form' => __('message.exercise_videos')]));
    }

    public function update(VideoGalleryRequest $request, $id)
    {
        if (!auth()->user()->can('videogallery-edit')) {
            return back()->withErrors(__('message.permission_denied_for_account'));
        }

        $video = VideoGallery::findOrFail($id);
        $video->update([
            'name' => $request->name,
            'equipment_ids' => array_map('intval', (array) $request->input('equipment_ids', [])),
            'bodypart_ids' => array_map('intval', (array) $request->input('bodypart_ids', [])),
            'workout_type_ids' => array_map('intval', (array) $request->input('workout_type_ids', [])),
            'injury_ids' => array_map('intval', (array) $request->input('injury_ids', [])),
            'joint_ids' => array_map('intval', (array) $request->input('joint_ids', [])),
        ]);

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
            ->withSuccess(__('message.update_form', ['form' => __('message.exercise_videos')]));
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('videogallery-delete')) {
            $message = __('message.permission_denied_for_account');
            return redirect()->back()->withErrors($message);
        }

        $video = VideoGallery::findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.exercise_videos')]);

        if ($video) {
            $video->clearMediaCollection('gallery_video');
            $video->clearMediaCollection('gallery_thumbnail');
            $video->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.exercise_videos')]);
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
