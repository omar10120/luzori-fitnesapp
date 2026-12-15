<?php

namespace App\DataTables;

use App\Models\WorkoutType;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DataTableTrait;

class WorkoutTypeDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->editColumn('name_ar', fn ($row) => $row->name_ar ?: ($row->title ?: '-'))
            ->editColumn('name_en', fn ($row) => $row->name_en ?: ($row->title ?: '-'))
            ->addColumn('action', function ($workouttype) {
                $id = $workouttype->id;
                return view('workouttype.action', compact('workouttype', 'id'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['action']);
    }

    public function query(WorkoutType $model)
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
        return 'ExerciseTypes_'.date('YmdHis');
    }
}
