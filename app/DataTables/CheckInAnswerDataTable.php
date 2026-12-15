<?php

namespace App\DataTables;

use App\Models\CheckInAnswer;
use App\Traits\DataTableTrait;
use Carbon\Carbon;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CheckInAnswerDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->editColumn('client_name', fn ($r) => optional($r->client)->display_name ?: '-')
            ->editColumn('client_code', fn ($r) => optional($r->client)->username ?: optional($r->client)->id ?: '-')
            ->editColumn('question_answer_type', function ($r) {
                $type = optional($r->question)->question_type;
                if (!$type) {
                    return '-';
                }

                return '<span class="badge rounded-pill" style="background:#93c5fd;color:#1e3a8a">'.e(strtoupper($type)).'</span>';
            })
            ->editColumn('answer', fn ($r) => \Illuminate\Support\Str::limit((string) $r->answer, 80) ?: '-')
            ->editColumn('answer_date', function ($r) {
                if (!$r->created_at) {
                    return '-';
                }

                return Carbon::parse($r->created_at)->format('Y-m-d H:i');
            })
            ->addColumn('action', fn ($r) => view('check_in_answer.action', ['id' => $r->id])->render())
            ->addIndexColumn()
            ->rawColumns(['action', 'question_answer_type']);
    }

    public function query(CheckInAnswer $model)
    {
        $q = $model->newQuery()->with(['client', 'checkIn', 'form', 'question']);

        if ($checkIn = request('check_in')) {
            $q->whereHas('checkIn', fn ($c) => $c->where('name', 'like', '%'.$checkIn.'%'));
        }
        if ($form = request('form')) {
            $q->whereHas('form', fn ($f) => $f->where('name', 'like', '%'.$form.'%'));
        }
        if ($question = request('question')) {
            $q->whereHas('question', fn ($qq) => $qq->where('title', 'like', '%'.$question.'%'));
        }
        if ($from = request('submitted_from')) {
            $q->whereDate('created_at', '>=', $from);
        }
        if ($to = request('submitted_to')) {
            $q->whereDate('created_at', '<=', $to);
        }

        return $q->orderByDesc('id');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->title('#')->searchable(false)->orderable(false),
            Column::computed('client_name')->title(__('message.client_name'))->searchable(false)->orderable(false),
            Column::computed('client_code')->title(__('message.client_code'))->searchable(false)->orderable(false),
            Column::computed('question_answer_type')->title(__('message.question_answer_type'))->searchable(false)->orderable(false),
            ['data' => 'answer', 'name' => 'answer', 'title' => __('message.answer')],
            Column::computed('answer_date')->title(__('message.answer_date'))->searchable(false)->orderable(false),
            Column::computed('action')->title(__('message.action'))->exportable(false)->printable(false),
        ];
    }
}
