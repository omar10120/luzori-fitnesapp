<?php

namespace App\DataTables;

use App\Models\Workout;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DataTableTrait;

class WorkoutDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->editColumn('customer.display_name', function ($query) {
                if ($query->visibility === 'public' && !$query->user_id) {
                    return __('message.global');
                }
                return optional($query->customer)->display_name ?? '-';
            })
            ->editColumn('price', function ($query) {
                return $query->price !== null ? $query->price : '-';
            })
            ->editColumn('status', function ($query) {
                $status = $query->status === 'active' ? 'primary' : 'warning';
                return '<span class="text-capitalize badge bg-'.$status.'">'.$query->status.'</span>';
            })
            ->editColumn('visibility', function ($query) {
                $label = ($query->visibility === 'public' && !$query->user_id) ? __('message.global') : __('message.client');
                $visibility = $query->visibility === 'public' ? 'primary' : 'warning';
                return '<span class="text-capitalize badge bg-'.$visibility.'">'.$label.'</span>';
            })
            ->editColumn('created_at', function ($query) {
                return dateAgoFormate($query->created_at, true);
            })
            ->addColumn('action', function ($workout) {
                $id = $workout->id;
                return view('workout.action', compact('workout', 'id'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['action', 'status', 'visibility']);
    }

    public function query(Workout $model)
    {
        return $this->applyScopes(
            Workout::query()->with(['customer:id,display_name', 'level', 'workouttype'])
        );
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->searchable(false)->title(__('message.srno'))->orderable(false),
            ['data' => 'title', 'name' => 'title', 'title' => __('message.title')],
            ['data' => 'customer.display_name', 'name' => 'customer.display_name', 'title' => __('message.audience'), 'orderable' => false],
            ['data' => 'price', 'name' => 'price', 'title' => __('message.price')],
            ['data' => 'status', 'name' => 'status', 'title' => __('message.status')],
            ['data' => 'visibility', 'name' => 'visibility', 'title' => __('message.visibility')],
            ['data' => 'created_at', 'name' => 'created_at', 'title' => __('message.created_at')],
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->title(__('message.action'))
                ->width(120)
                ->addClass('text-center hide-search'),
        ];
    }
}
