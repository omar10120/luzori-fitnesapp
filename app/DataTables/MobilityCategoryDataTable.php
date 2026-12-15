<?php

namespace App\DataTables;

use App\Models\MobilityCategory;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DataTableTrait;

class MobilityCategoryDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('action', function ($row) {
                $id = $row->id;
                return view('mobility_category.action', compact('row', 'id'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['action']);
    }

    public function query(MobilityCategory $model)
    {
        return $model->newQuery()->orderByDesc('id');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->searchable(false)->title('#')->orderable(false),
            ['data' => 'name', 'name' => 'name', 'title' => __('message.name')],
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
        return 'MobilityCategories_'.date('YmdHis');
    }
}
