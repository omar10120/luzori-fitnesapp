<?php

namespace App\Http\Controllers;

use App\DataTables\CheckInAnswerDataTable;
use App\Helpers\AuthHelper;
use App\Models\CheckInAnswer;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CheckInAnswerController extends Controller
{
    public function index(CheckInAnswerDataTable $dataTable)
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }
        $pageTitle = __('message.check_in_ques_ans');
        $assets = ['data-table'];
        $headerAction = '';
        $include_filter_file = view('check_in_answer.filters')->render();

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction', 'include_filter_file'));
    }

    public function export(): StreamedResponse
    {
        if (!auth()->user()->can('user-list')) {
            abort(403);
        }

        $query = CheckInAnswer::with(['client', 'checkIn', 'form', 'question'])->orderByDesc('id');
        if ($checkIn = request('check_in')) {
            $query->whereHas('checkIn', fn ($c) => $c->where('name', 'like', '%'.$checkIn.'%'));
        }
        if ($form = request('form')) {
            $query->whereHas('form', fn ($f) => $f->where('name', 'like', '%'.$form.'%'));
        }
        if ($question = request('question')) {
            $query->whereHas('question', fn ($qq) => $qq->where('title', 'like', '%'.$question.'%'));
        }
        if ($from = request('submitted_from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = request('submitted_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $filename = 'check-in-answers-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Client Name', 'Client Code', 'Question Type', 'Answer', 'Answer Date', 'Check In', 'Form', 'Question']);
            $query->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $row) {
                    fputcsv($out, [
                        optional($row->client)->display_name,
                        optional($row->client)->username ?: optional($row->client)->id,
                        optional($row->question)->question_type,
                        $row->answer,
                        optional($row->created_at)?->format('Y-m-d H:i'),
                        optional($row->checkIn)->name,
                        optional($row->form)->name,
                        optional($row->question)->title,
                    ]);
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function destroy($id)
    {
        CheckInAnswer::findOrFail($id)->delete();
        $message = __('message.delete_form', ['form' => __('message.answer')]);
        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }
}
