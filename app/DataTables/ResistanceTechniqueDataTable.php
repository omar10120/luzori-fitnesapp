<?php

namespace App\DataTables;

use App\Models\ResistanceTechnique;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DataTableTrait;

class ResistanceTechniqueDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->editColumn('has_value', function ($row) {
                return $row->has_value ? __('message.yes') : __('message.no');
            })
            ->addColumn('action', function ($row) {
                $id = $row->id;
                return view('resistance_technique.action', compact('row', 'id'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['action']);
    }

    public function query(ResistanceTechnique $model)
    {
        return $model->newQuery()->orderByDesc('id');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')
                ->searchable(false)
                ->title('#')
                ->orderable(false),
            ['data' => 'name', 'name' => 'name', 'title' => __('message.name')],
            ['data' => 'has_value', 'name' => 'has_value', 'title' => __('message.has_value')],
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
        return 'ResistanceTechniques_'.date('YmdHis');
    }
}
