<?php

namespace App\Http\Controllers;

use App\DataTables\CheckInDataTable;
use App\Helpers\AuthHelper;
use App\Models\CheckIn;
use App\Models\CheckInForm;
use App\Models\CheckInType;
use App\Models\Program;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    public function index(CheckInDataTable $dataTable)
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }
        $pageTitle = __('message.check_ins');
        $assets = ['data-table'];
        $headerAction = $auth_user->can('user-add')
            ? '<a href="'.route('check-in.create').'" class="btn btn-sm btn-dark">+ '.__('message.create').'</a>'
            : '';
        $programs = Program::orderBy('name')->pluck('name', 'id');
        $include_filter_file = view('check_in.filters', compact('programs'))->render();

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction', 'include_filter_file'));
    }

    public function create()
    {
        $pageTitle = __('message.create_check_in');
        $types = CheckInType::active()->orderBy('name_en')->get()->mapWithKeys(fn ($t) => [$t->id => $t->display_name]);
        $programs = Program::orderBy('name')->pluck('name', 'id');
        $forms = CheckInForm::active()->orderBy('name')->get();
        $checkIns = CheckIn::orderBy('name')->pluck('name', 'id');
        $selectedForms = [];

        return view('check_in.form', compact('pageTitle', 'types', 'programs', 'forms', 'checkIns', 'selectedForms'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $checkIn = CheckIn::create(collect($data)->except(['forms'])->all() + [
            'send_automatic' => $request->boolean('send_automatic'),
        ]);
        $checkIn->forms()->sync($request->input('forms', []));

        return redirect()->route('check-in.index')->withSuccess(__('message.save_form', ['form' => __('message.check_in')]));
    }

    public function edit($id)
    {
        $data = CheckIn::with('forms')->findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.check_in')]);
        $types = CheckInType::active()->orderBy('name_en')->get()->mapWithKeys(fn ($t) => [$t->id => $t->display_name]);
        $programs = Program::orderBy('name')->pluck('name', 'id');
        $forms = CheckInForm::active()->orderBy('name')->get();
        $checkIns = CheckIn::where('id', '!=', $id)->orderBy('name')->pluck('name', 'id');
        $selectedForms = $data->forms->pluck('id')->all();

        return view('check_in.form', compact('data', 'id', 'pageTitle', 'types', 'programs', 'forms', 'checkIns', 'selectedForms'));
    }

    public function update(Request $request, $id)
    {
        $checkIn = CheckIn::findOrFail($id);
        $data = $this->validated($request);
        $checkIn->fill(collect($data)->except(['forms'])->all() + [
            'send_automatic' => $request->boolean('send_automatic'),
        ])->save();
        $checkIn->forms()->sync($request->input('forms', []));

        return redirect()->route('check-in.index')->withSuccess(__('message.update_form', ['form' => __('message.check_in')]));
    }

    public function destroy($id)
    {
        CheckIn::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.check_in')]);
        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'request_every_days' => 'required|integer|min:1',
            'related_program_id' => 'nullable|exists:programs,id',
            'language' => 'required|in:en,ar',
            'check_in_type_id' => 'nullable|exists:check_in_types,id',
            'next_assessment_id' => 'nullable|exists:check_ins,id',
            'status' => 'required|in:active,inactive',
            'forms' => 'nullable|array',
            'forms.*' => 'exists:check_in_forms,id',
        ]);
    }
}
