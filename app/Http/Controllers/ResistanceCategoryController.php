<?php

namespace App\Http\Controllers;

use App\DataTables\ResistanceCategoryDataTable;
use App\Helpers\AuthHelper;
use App\Http\Requests\ResistanceCategoryRequest;
use App\Models\ResistanceCategory;

class ResistanceCategoryController extends Controller
{
    public function index(ResistanceCategoryDataTable $dataTable)
    {
        $pageTitle = __('message.categories');
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('workout-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $assets = ['data-table'];
        $headerAction = $auth_user->can('workout-add')
            ? '<a href="'.route('resistance-category.create').'" class="btn btn-sm btn-dark" role="button">+ '.__('message.create').'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.resistance_category_form');

        return view('resistance_category.form', compact('pageTitle'));
    }

    public function store(ResistanceCategoryRequest $request)
    {
        if (!auth()->user()->can('workout-add')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        ResistanceCategory::create($request->only(['name', 'status']));

        return redirect()
            ->route('resistance-category.index')
            ->withSuccess(__('message.save_form', ['form' => __('message.resistance_categories')]));
    }

    public function edit($id)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $data = ResistanceCategory::findOrFail($id);
        $pageTitle = __('message.resistance_category_form');

        return view('resistance_category.form', compact('data', 'id', 'pageTitle'));
    }

    public function update(ResistanceCategoryRequest $request, $id)
    {
        if (!auth()->user()->can('workout-edit')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $row = ResistanceCategory::findOrFail($id);
        $row->fill($request->only(['name', 'status']))->save();

        return redirect()
            ->route('resistance-category.index')
            ->withSuccess(__('message.update_form', ['form' => __('message.resistance_categories')]));
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('workout-delete')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        ResistanceCategory::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.resistance_categories')]);

        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }
}
