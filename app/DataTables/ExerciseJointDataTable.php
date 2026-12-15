<?php

namespace App\DataTables;

use App\Models\ExerciseJoint;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DataTableTrait;

class ExerciseJointDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('action', function ($row) {
                $id = $row->id;
                return view('exercise_joint.action', compact('row', 'id'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['action']);
    }

    public function query(ExerciseJoint $model)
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
        return 'ExerciseJoints_'.date('YmdHis');
    }
}
