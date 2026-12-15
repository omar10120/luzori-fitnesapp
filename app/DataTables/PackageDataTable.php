<?php

namespace App\DataTables;

use App\Models\Package;
use App\Traits\DataTableTrait;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PackageDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->editColumn('status', function ($query) {
                $status = $query->status === 'active' ? 'primary' : 'warning';

                return '<span class="text-capitalize badge bg-'.$status.'">'.$query->status.'</span>';
            })
            ->editColumn('duration_unit', function ($package) {
                return match ($package->duration_unit) {
                    'monthly' => __('message.monthly'),
                    'yearly' => __('message.yearly'),
                    default => $package->duration_unit,
                };
            })
            ->addColumn('price', function ($package) {
                return getPriceFormat($package->price);
            })
            ->editColumn('can_edit_workout', function ($package) {
                return $package->can_edit_workout ? __('message.yes') : __('message.no');
            })
            ->editColumn('includes_follow_up', function ($package) {
                return $package->includes_follow_up ? __('message.with_follow_up') : __('message.without_follow_up');
            })
            ->editColumn('workout_programs_limit', function ($package) {
                return $package->workout_programs_limit ?? '-';
            })
            ->editColumn('diet_programs_limit', function ($package) {
                return $package->diet_programs_limit ?? '-';
            })
            ->addColumn('action', function ($package) {
                $id = $package->id;

                return view('package.action', compact('package', 'id'))->render();
            })
            ->addIndexColumn()
            ->order(function ($query) {
                if (request()->has('order')) {
                    $order = request()->order[0];
                    $column_index = $order['column'];
                    $column_name = 'id';
                    $direction = 'desc';
                    if ($column_index != 0) {
                        $column_name = request()->columns[$column_index]['data'];
                        $direction = $order['dir'];
                    }
                    $query->orderBy($column_name, $direction);
                }
            })
            ->rawColumns(['action', 'status']);
    }

    public function query(Package $model)
    {
        return $model->newQuery();
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')
                ->searchable(false)
                ->title(__('message.srno'))
                ->orderable(false),
            ['data' => 'name', 'name' => 'name', 'title' => __('message.name')],
            ['data' => 'duration', 'name' => 'duration', 'title' => __('message.duration')],
            ['data' => 'duration_unit', 'name' => 'duration_unit', 'title' => __('message.duration_unit')],
            ['data' => 'price', 'name' => 'price', 'title' => __('message.price')],
            ['data' => 'workout_programs_limit', 'name' => 'workout_programs_limit', 'title' => __('message.workout_programs_limit')],
            ['data' => 'diet_programs_limit', 'name' => 'diet_programs_limit', 'title' => __('message.diet_programs_limit')],
            Column::computed('can_edit_workout')->title(__('message.can_edit_workout'))->searchable(false)->orderable(false),
            Column::computed('includes_follow_up')->title(__('message.includes_follow_up'))->searchable(false)->orderable(false),
            ['data' => 'status', 'name' => 'status', 'title' => __('message.status')],
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->title(__('message.action'))
                ->width(60)
                ->addClass('text-center hide-search'),
        ];
    }
}
