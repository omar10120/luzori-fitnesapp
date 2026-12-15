<?php

namespace App\Http\Controllers;

use App\DataTables\PackageDataTable;
use App\Helpers\AuthHelper;
use App\Http\Requests\PackageRequest;
use App\Models\Package;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PackageController extends Controller
{
    public function index(PackageDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title', ['form' => __('message.packages')]);
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('package-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $assets = ['data-table'];
        $headerAction = $auth_user->can('package-add')
            ? '<a href="'.route('package.create').'" class="btn btn-sm btn-dark" role="button">+ '.__('message.add_form_title', ['form' => __('message.package')]).'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        if (!auth()->user()->can('package-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.add_form_title', ['form' => __('message.package')]);
        $users = User::where('status', 'active')->where('user_type', 'user')->orderBy('display_name')->pluck('display_name', 'id');

        return view('package.form', compact('pageTitle', 'users'));
    }

    public function store(PackageRequest $request)
    {
        if (!auth()->user()->can('package-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        DB::transaction(function () use ($request) {
            $package = Package::create($this->packageAttributes($request));

            if ($request->hasFile('package_image')) {
                storeMediaFile($package, $request->package_image, 'package_image');
            }

            $package->users()->attach($request->users ?? []);
        });

        return redirect()->route('package.index')->withSuccess(__('message.save_form', ['form' => __('message.package')]));
    }

    public function show($id)
    {
        return redirect()->route('package.edit', $id);
    }

    public function edit($id)
    {
        if (!auth()->user()->can('package-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $data = Package::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.package')]);
        $users = User::where('status', 'active')->where('user_type', 'user')->orderBy('display_name')->pluck('display_name', 'id');

        return view('package.form', compact('data', 'id', 'pageTitle', 'users'));
    }

    public function update(PackageRequest $request, $id)
    {
        if (!auth()->user()->can('package-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $package = Package::findOrFail($id);

        DB::transaction(function () use ($request, $package) {
            $package->fill($this->packageAttributes($request))->save();
            $package->users()->sync($request->users ?? []);

            if ($request->hasFile('package_image')) {
                $package->clearMediaCollection('package_image');
                $package->addMediaFromRequest('package_image')->toMediaCollection('package_image');
            }
        });

        return redirect()->route('package.index')->withSuccess(__('message.update_form', ['form' => __('message.package')]));
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('package-delete')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $package = Package::findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.package')]);

        if ($package) {
            $package->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.package')]);
        }

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->with($status, $message);
    }

    protected function packageAttributes(PackageRequest $request): array
    {
        $includesFollowUp = $request->boolean('includes_follow_up');

        return [
            'name' => $request->name,
            'duration_unit' => $request->duration_unit,
            'duration' => $request->duration,
            'price' => $request->price,
            'description' => $request->description,
            'status' => $request->status,
            'follow_up_price' => $includesFollowUp ? 0 : ($request->follow_up_price ?? 0),
            'food_recognition_limit' => $request->food_recognition_limit,
            'can_edit_workout' => $request->boolean('can_edit_workout'),
            'includes_follow_up' => $includesFollowUp,
            'workout_programs_limit' => $request->workout_programs_limit,
            'diet_programs_limit' => $request->diet_programs_limit,
            'diet_id' => null,
            'advice_id' => null,
        ];
    }
}
