<?php

namespace App\DataTables;

use App\Models\CheckInType;
use App\Traits\DataTableTrait;
use Carbon\Carbon;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CheckInTypeDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addColumn('since', function ($r) {
                if (!$r->created_at) {
                    return '-';
                }
                $relative = Carbon::parse($r->created_at)->diffForHumans();
                $absolute = Carbon::parse($r->created_at)->format('Y-m-d h:i a');

                return '<div>'.e($relative).'</div><small class="text-muted">'.e($absolute).'</small>';
            })
            ->addColumn('action', fn ($r) => view('check_in_type.action', ['id' => $r->id])->render())
            ->addIndexColumn()
            ->rawColumns(['action', 'since']);
    }

    public function query(CheckInType $model)
    {
        return $model->newQuery()->orderByDesc('id');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->title('#')->searchable(false)->orderable(false),
            ['data' => 'name_en', 'name' => 'name_en', 'title' => __('message.name_en')],
            Column::computed('since')->title(__('message.since'))->searchable(false)->orderable(false),
            Column::computed('action')->title(__('message.actions'))->exportable(false)->printable(false),
        ];
    }
}
