<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DataTables\EquipmentDataTable;
use App\Models\Equipment;
use App\Helpers\AuthHelper;

use App\Http\Requests\EquipmentRequest;

class EquipmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(EquipmentDataTable $dataTable)
    {
        $pageTitle = __('message.exercise_tools');
        $auth_user = AuthHelper::authSession();
        if( !$auth_user->can('equipment-list') ) {
            $message = __('message.permission_denied_for_account');
            return redirect()->back()->withErrors($message);
        }
        $assets = ['data-table'];

        $headerAction = $auth_user->can('equipment-add')
            ? '<a href="'.route('equipment.create').'" class="btn btn-sm btn-dark" role="button">+ '.__('message.create').'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if( !auth()->user()->can('equipment-add') ) {
            $message = __('message.permission_denied_for_account');
            return redirect()->back()->withErrors($message);
        }

        $pageTitle = __('message.add_form_title', ['form' => __('message.exercise_tools')]);

        return view('equipment.form', compact('pageTitle'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EquipmentRequest $request)
    {
        if( !auth()->user()->can('equipment-add') ) {
            $message = __('message.permission_denied_for_account');
            return redirect()->back()->withErrors($message);
        }

        $equipment = Equipment::create($request->only(['name_ar', 'name_en', 'title', 'status']));

        if ($request->hasFile('equipment_image')) {
            storeMediaFile($equipment, $request->file('equipment_image'), 'equipment_image');
        }

        return redirect()->route('equipment.index')->withSuccess(__('message.save_form', ['form' => __('message.exercise_tools')]));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Equipment::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if( !auth()->user()->can('equipment-edit') ) {
            $message = __('message.permission_denied_for_account');
            return redirect()->back()->withErrors($message);
        }

        $data = Equipment::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.exercise_tools')]);

        return view('equipment.form', compact('data', 'id', 'pageTitle'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(EquipmentRequest $request, $id)
    {
        if( !auth()->user()->can('equipment-edit') ) {
            $message = __('message.permission_denied_for_account');
            return redirect()->back()->withErrors($message);
        }

        $equipment = Equipment::findOrFail($id);
        $equipment->fill($request->only(['name_ar', 'name_en', 'title', 'status']))->save();

        if ($request->hasFile('equipment_image')) {
            $equipment->clearMediaCollection('equipment_image');
            $equipment->addMediaFromRequest('equipment_image')->toMediaCollection('equipment_image');
        }

        return redirect()->route('equipment.index')->withSuccess(__('message.update_form', ['form' => __('message.exercise_tools')]));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if( !auth()->user()->can('equipment-delete') ) {
            $message = __('message.permission_denied_for_account');
            return redirect()->back()->withErrors($message);
        }

        $equipment = Equipment::findOrFail($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.exercise_tools')]);

        if ($equipment != '') {
            $equipment->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.exercise_tools')]);
        }

        if(request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message ]);
        }

        return redirect()->back()->with($status,$message);
    }
}
