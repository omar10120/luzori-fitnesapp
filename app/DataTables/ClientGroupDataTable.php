<?php

namespace App\DataTables;

use App\Models\ClientGroup;
use App\Traits\DataTableTrait;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ClientGroupDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addColumn('clients_count', fn ($row) => (int) $row->clients_count)
            ->addColumn('action', fn ($row) => view('client_group.action', ['id' => $row->id])->render())
            ->addIndexColumn()
            ->rawColumns(['action']);
    }

    public function query(ClientGroup $model)
    {
        return $model->newQuery()->withCount('clients')->orderByDesc('id');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->title('#')->searchable(false)->orderable(false),
            ['data' => 'name', 'name' => 'name', 'title' => __('message.name')],
            Column::computed('clients_count')->title(__('message.clients'))->searchable(false)->orderable(false),
            Column::computed('action')->title(__('message.actions'))->exportable(false)->printable(false),
        ];
    }
}
