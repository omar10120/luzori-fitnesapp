<?php

namespace App\Http\Controllers;

use App\DataTables\CheckInQuestionDataTable;
use App\Helpers\AuthHelper;
use App\Models\CheckInLabel;
use App\Models\CheckInQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckInQuestionController extends Controller
{
    public function index(CheckInQuestionDataTable $dataTable)
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }
        $pageTitle = __('message.check_in_questions');
        $assets = ['data-table'];
        $headerAction = $auth_user->can('user-add')
            ? '<a href="'.route('check-in-question.create').'" class="btn btn-sm btn-dark">+ '.__('message.create').'</a>'
            : '';
        $labels = CheckInLabel::active()->orderBy('name_en')->get()->mapWithKeys(fn ($l) => [$l->id => $l->display_name]);
        $include_filter_file = view('check_in_question.filters', compact('labels'))->render();

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction', 'include_filter_file'));
    }

    public function create()
    {
        $pageTitle = __('message.add_form_title', ['form' => __('message.question')]);
        $labels = CheckInLabel::active()->orderBy('name_en')->get()->mapWithKeys(fn ($l) => [$l->id => $l->display_name]);

        return view('check_in_question.form', compact('pageTitle', 'labels'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        if (!empty($data['options_text'])) {
            $data['options'] = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $data['options_text']))));
        }
        unset($data['options_text']);
        CheckInQuestion::create($data);

        return redirect()->route('check-in-question.index')->withSuccess(__('message.save_form', ['form' => __('message.question')]));
    }

    public function edit($id)
    {
        $data = CheckInQuestion::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.question')]);
        $labels = CheckInLabel::active()->orderBy('name_en')->get()->mapWithKeys(fn ($l) => [$l->id => $l->display_name]);

        return view('check_in_question.form', compact('data', 'id', 'pageTitle', 'labels'));
    }

    public function update(Request $request, $id)
    {
        $row = CheckInQuestion::findOrFail($id);
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        if (!empty($data['options_text'])) {
            $data['options'] = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $data['options_text']))));
        } else {
            $data['options'] = null;
        }
        unset($data['options_text']);
        $row->fill($data)->save();

        return redirect()->route('check-in-question.index')->withSuccess(__('message.update_form', ['form' => __('message.question')]));
    }

    public function destroy($id)
    {
        CheckInQuestion::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.question')]);
        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:500',
            'slug' => 'nullable|string|max:255',
            'question_type' => 'required|in:text,number,select,checkbox,radio,textarea,file,date',
            'options_text' => 'nullable|string',
            'language' => 'required|in:en,ar',
            'label_id' => 'nullable|exists:check_in_labels,id',
            'status' => 'required|in:active,inactive',
        ]);
    }
}
