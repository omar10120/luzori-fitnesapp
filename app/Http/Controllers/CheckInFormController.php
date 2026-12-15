<?php

namespace App\Http\Controllers;

use App\DataTables\CheckInFormDataTable;
use App\Helpers\AuthHelper;
use App\Models\CheckInForm;
use App\Models\CheckInQuestion;
use App\Models\CheckInType;
use Illuminate\Http\Request;

class CheckInFormController extends Controller
{
    public function index(CheckInFormDataTable $dataTable)
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }
        $pageTitle = __('message.check_in_forms');
        $assets = ['data-table'];
        $headerAction = $auth_user->can('user-add')
            ? '<a href="'.route('check-in-form.create').'" class="btn btn-sm btn-dark">+ '.__('message.create').'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        $pageTitle = __('message.create_check_in_form');
        $types = CheckInType::active()->orderBy('name_en')->get()->mapWithKeys(fn ($t) => [$t->id => $t->display_name]);
        $questions = CheckInQuestion::active()->orderBy('title')->pluck('title', 'id');
        $selectedQuestions = [];

        return view('check_in_form.form', compact('pageTitle', 'types', 'questions', 'selectedQuestions'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $form = CheckInForm::create(collect($data)->only(['name', 'language', 'check_in_type_id', 'status'])->all());
        $this->syncQuestions($form, $request->input('questions', []));

        return redirect()->route('check-in-form.index')->withSuccess(__('message.save_form', ['form' => __('message.check_in_form')]));
    }

    public function edit($id)
    {
        $data = CheckInForm::with('questions')->findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.check_in_form')]);
        $types = CheckInType::active()->orderBy('name_en')->get()->mapWithKeys(fn ($t) => [$t->id => $t->display_name]);
        $questions = CheckInQuestion::active()->orderBy('title')->pluck('title', 'id');
        $selectedQuestions = $data->questions->pluck('id')->all();

        return view('check_in_form.form', compact('data', 'id', 'pageTitle', 'types', 'questions', 'selectedQuestions'));
    }

    public function update(Request $request, $id)
    {
        $form = CheckInForm::findOrFail($id);
        $data = $this->validated($request);
        $form->fill(collect($data)->only(['name', 'language', 'check_in_type_id', 'status'])->all())->save();
        $this->syncQuestions($form, $request->input('questions', []));

        return redirect()->route('check-in-form.index')->withSuccess(__('message.update_form', ['form' => __('message.check_in_form')]));
    }

    public function destroy($id)
    {
        CheckInForm::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.check_in_form')]);
        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'check_in_type_id' => 'required|exists:check_in_types,id',
            'language' => 'required|in:en,ar',
            'status' => 'nullable|in:active,inactive',
            'questions' => 'nullable|array',
            'questions.*' => 'exists:check_in_questions,id',
        ]);
        $data['status'] = $data['status'] ?? 'active';

        return $data;
    }

    protected function syncQuestions(CheckInForm $form, array $questionIds): void
    {
        $sync = [];
        foreach (array_values($questionIds) as $i => $qid) {
            $sync[$qid] = ['sequence' => $i + 1];
        }
        $form->questions()->sync($sync);
    }
}
