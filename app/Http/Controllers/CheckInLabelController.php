<?php

namespace App\Http\Controllers;

use App\DataTables\CheckInLabelDataTable;
use App\Helpers\AuthHelper;
use App\Models\CheckInLabel;
use Illuminate\Http\Request;

class CheckInLabelController extends Controller
{
    public function index(CheckInLabelDataTable $dataTable)
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }
        $pageTitle = __('message.labels');
        $assets = ['data-table'];
        $headerAction = $auth_user->can('user-add')
            ? '<a href="'.route('check-in-label.create').'" class="btn btn-sm btn-dark">+ '.__('message.create').'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        $pageTitle = __('message.add_form_title', ['form' => __('message.label')]);

        return view('check_in_label.form', compact('pageTitle'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        CheckInLabel::create($data);

        return redirect()->route('check-in-label.index')->withSuccess(__('message.save_form', ['form' => __('message.label')]));
    }

    public function edit($id)
    {
        $data = CheckInLabel::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.label')]);

        return view('check_in_label.form', compact('data', 'id', 'pageTitle'));
    }

    public function update(Request $request, $id)
    {
        CheckInLabel::findOrFail($id)->fill($this->validated($request))->save();

        return redirect()->route('check-in-label.index')->withSuccess(__('message.update_form', ['form' => __('message.label')]));
    }

    public function destroy($id)
    {
        CheckInLabel::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.label')]);
        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'required|string|max:20',
            'status' => 'nullable|in:active,inactive',
        ]);
        $data['status'] = $data['status'] ?? 'active';
        $data['name_en'] = $data['name'];
        $data['name_ar'] = $data['name'];

        return $data;
    }
}
