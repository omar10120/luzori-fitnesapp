<?php

namespace App\DataTables;

use App\Models\CheckIn;
use App\Traits\DataTableTrait;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CheckInDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->editColumn('type', fn ($r) => optional($r->type)->display_name ?: '-')
            ->editColumn('related_program', fn ($r) => optional($r->relatedProgram)->name ?: '-')
            ->editColumn('language', fn ($r) => strtoupper($r->language))
            ->editColumn('send_automatic', fn ($r) => $r->send_automatic ? __('message.yes') : __('message.no'))
            ->addColumn('forms_count', fn ($r) => (int) $r->forms_count)
            ->editColumn('status', fn ($r) => '<span class="badge bg-'.($r->status === 'active' ? 'primary' : 'warning').'">'.$r->status.'</span>')
            ->addColumn('action', fn ($r) => view('check_in.action', ['id' => $r->id])->render())
            ->addIndexColumn()
            ->rawColumns(['action', 'status']);
    }

    public function query(CheckIn $model)
    {
        $q = $model->newQuery()->with(['type', 'relatedProgram'])->withCount('forms');

        if ($name = request('name')) {
            $q->where('name', 'like', '%'.$name.'%');
        }
        if ($type = request('question_type')) {
            // unused placeholder for filter parity
        }
        if ($program = (int) request('related_program_id')) {
            $q->where('related_program_id', $program);
        }
        if ($formName = request('form_name')) {
            $q->whereHas('forms', fn ($f) => $f->where('name', 'like', '%'.$formName.'%'));
        }

        return $q->orderByDesc('id');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->title('#')->searchable(false)->orderable(false),
            ['data' => 'name', 'name' => 'name', 'title' => __('message.name')],
            ['data' => 'request_every_days', 'name' => 'request_every_days', 'title' => __('message.request_every_days')],
            Column::computed('type')->title(__('message.check_in_type'))->searchable(false)->orderable(false),
            Column::computed('related_program')->title(__('message.related_program'))->searchable(false)->orderable(false),
            ['data' => 'language', 'name' => 'language', 'title' => __('message.language')],
            Column::computed('forms_count')->title(__('message.check_in_forms'))->searchable(false)->orderable(false),
            ['data' => 'send_automatic', 'name' => 'send_automatic', 'title' => __('message.send_automatic')],
            ['data' => 'status', 'name' => 'status', 'title' => __('message.status')],
            Column::computed('action')->title(__('message.action'))->exportable(false)->printable(false),
        ];
    }
}
