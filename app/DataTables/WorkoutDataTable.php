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
            ->editColumn('category', function ($query) {
                if (($this->plan_type ?? 'resistance') === 'fitness') {
                    return optional($query->fitnessCategory)->name ?: '-';
                }
                if (($this->plan_type ?? 'resistance') === 'mobility') {
                    return optional($query->mobilityCategory)->name ?: '-';
                }
                return '-';
            })
            ->editColumn('is_free', function ($query) {
                return $query->is_free ? __('message.yes') : __('message.no');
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
        $planType = $this->plan_type ?? request('plan_type', 'resistance');

        $query = Workout::query()
            ->planType($planType)
            ->with(['customer:id,display_name', 'level', 'workouttype', 'fitnessCategory', 'mobilityCategory']);

        if (request()->filled('status')) {
            $query->where('status', request('status'));
        }
        if (request()->filled('user_id')) {
            $query->where('user_id', (int) request('user_id'));
        }
        if (request()->filled('is_free') && in_array($planType, ['fitness', 'mobility'], true)) {
            $query->where('is_free', (int) request('is_free'));
        }
        if ($categoryId = (int) request('category_id')) {
            if ($planType === 'fitness') {
                $query->where('fitness_category_id', $categoryId);
            } elseif ($planType === 'mobility') {
                $query->where('mobility_category_id', $categoryId);
            }
        }

        return $this->applyScopes($query);
    }

    protected function getColumns()
    {
        $planType = $this->plan_type ?? request('plan_type', 'resistance');
        $columns = [
            Column::make('DT_RowIndex')->searchable(false)->title('#')->orderable(false),
            ['data' => 'title', 'name' => 'title', 'title' => __('message.title')],
            ['data' => 'customer.display_name', 'name' => 'customer.display_name', 'title' => __('message.user'), 'orderable' => false],
        ];

        if (in_array($planType, ['fitness', 'mobility'], true)) {
            $columns[] = Column::computed('category')->title(__('message.categories'))->searchable(false)->orderable(false);
            $columns[] = ['data' => 'is_free', 'name' => 'is_free', 'title' => __('message.set_free')];
        } else {
            $columns[] = ['data' => 'price', 'name' => 'price', 'title' => __('message.price')];
            $columns[] = ['data' => 'visibility', 'name' => 'visibility', 'title' => __('message.visibility')];
        }

        $columns[] = ['data' => 'status', 'name' => 'status', 'title' => __('message.status')];
        $columns[] = ['data' => 'created_at', 'name' => 'created_at', 'title' => __('message.created_at')];
        $columns[] = Column::computed('action')
            ->exportable(false)
            ->printable(false)
            ->title(__('message.action'))
            ->width(120)
            ->addClass('text-center hide-search');

        return $columns;
    }

    protected function filename(): string
    {
        return 'Workouts_'.date('YmdHis');
    }
}
