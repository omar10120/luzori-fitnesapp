<?php

namespace App\DataTables;

use App\Models\ClientType;
use App\Traits\DataTableTrait;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ClientTypeDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addColumn('action', fn ($row) => view('client_type.action', ['id' => $row->id])->render())
            ->addIndexColumn()
            ->rawColumns(['action']);
    }

    public function query(ClientType $model)
    {
        return $model->newQuery()->orderBy('id');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->title('#')->searchable(false)->orderable(false),
            ['data' => 'name', 'name' => 'name', 'title' => __('message.name')],
            Column::computed('action')->title(__('message.actions'))->exportable(false)->printable(false),
        ];
    }
}
