<?php

namespace App\DataTables;

use App\Models\Injure;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DataTableTrait;

class InjureDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('clients', function ($row) {
                return (int) $row->clients_count;
            })
            ->addColumn('action', function ($row) {
                $id = $row->id;
                return view('injure.action', compact('row', 'id'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['action']);
    }

    public function query(Injure $model)
    {
        return $model->newQuery()
            ->withCount(['clientInjuries as clients_count'])
            ->orderByDesc('id');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->searchable(false)->title('#')->orderable(false),
            ['data' => 'name_ar', 'name' => 'name_ar', 'title' => __('message.name_ar')],
            ['data' => 'name_en', 'name' => 'name_en', 'title' => __('message.name_en')],
            Column::computed('clients')
                ->title(__('message.clients'))
                ->searchable(false)
                ->orderable(false)
                ->addClass('text-center'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->title(__('message.action'))
                ->width(60)
                ->addClass('text-center hide-search'),
        ];
    }

    protected function filename(): string
    {
        return 'Injures_'.date('YmdHis');
    }
}
