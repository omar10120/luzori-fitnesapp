<?php

namespace App\DataTables;

use App\Models\BodyPart;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DataTableTrait;

class BodyPartDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->editColumn('name_ar', fn ($row) => $row->name_ar ?: ($row->title ?: '-'))
            ->editColumn('name_en', fn ($row) => $row->name_en ?: ($row->title ?: '-'))
            ->addColumn('action', function ($bodypart) {
                $id = $bodypart->id;
                return view('bodypart.action', compact('bodypart', 'id'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['action']);
    }

    public function query(BodyPart $model)
    {
        return $model->newQuery()->orderByDesc('id');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->searchable(false)->title('#')->orderable(false),
            ['data' => 'name_ar', 'name' => 'name_ar', 'title' => __('message.name_ar')],
            ['data' => 'name_en', 'name' => 'name_en', 'title' => __('message.name_en')],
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
        return 'ExerciseMuscles_'.date('YmdHis');
    }
}
