<?php

namespace App\DataTables;

use App\Models\CheckInQuestion;
use App\Traits\DataTableTrait;
use Carbon\Carbon;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CheckInQuestionDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->editColumn('title', function ($r) {
                $slug = $r->slug ?: \Illuminate\Support\Str::slug($r->title);
                return '<div>'.e($r->title).'</div><small class="text-muted border border-dashed px-1 rounded">'.e($slug).'</small>';
            })
            ->editColumn('question_type', function ($r) {
                return '<span class="badge rounded-pill" style="background:#93c5fd;color:#1e3a8a">'.e(strtoupper($r->question_type)).'</span>';
            })
            ->addColumn('since', function ($r) {
                if (!$r->created_at) {
                    return '-';
                }
                $relative = Carbon::parse($r->created_at)->diffForHumans();
                $absolute = Carbon::parse($r->created_at)->format('Y-m-d h:i a');

                return '<div>'.e($relative).'</div><small class="text-muted">'.e($absolute).'</small>';
            })
            ->addColumn('action', fn ($r) => view('check_in_question.action', ['id' => $r->id])->render())
            ->addIndexColumn()
            ->rawColumns(['action', 'title', 'question_type', 'since']);
    }

    public function query(CheckInQuestion $model)
    {
        $q = $model->newQuery()->with('label');
        if ($type = request('question_type')) {
            $q->where('question_type', $type);
        }
        if ($labelId = (int) request('label_id')) {
            $q->where('label_id', $labelId);
        }

        return $q->orderByDesc('id');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->title('#')->searchable(false)->orderable(false),
            ['data' => 'title', 'name' => 'title', 'title' => __('message.title')],
            ['data' => 'question_type', 'name' => 'question_type', 'title' => __('message.type')],
            Column::computed('since')->title(__('message.since'))->searchable(false)->orderable(false),
            Column::computed('action')->title(__('message.actions'))->exportable(false)->printable(false),
        ];
    }
}
