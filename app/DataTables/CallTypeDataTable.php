<?php

namespace App\DataTables;

use App\Models\CallType;
use App\Traits\DataTableTrait;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CallTypeDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addColumn('action', fn ($row) => view('call_type.action', ['id' => $row->id])->render())
            ->addIndexColumn()
            ->rawColumns(['action']);
    }

    public function query(CallType $model)
    {
        return $model->newQuery()->orderBy('id');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->title('#')->searchable(false)->orderable(false),
            ['data' => 'name', 'name' => 'name', 'title' => __('message.client_call_type')],
            Column::computed('action')->title(__('message.actions'))->exportable(false)->printable(false),
        ];
    }
}
