<?php

namespace App\DataTables;

use App\Models\Diet;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DataTableTrait;

class DietDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->editColumn('customer.display_name', function ($query) {
                return optional($query->customer)->display_name ?? '-';
            })
            ->editColumn('categorydiet.title', function ($query) {
                return optional($query->categorydiet)->title ?? '-';
            })
            ->editColumn('total_time', function ($query) {
                return $query->total_time.' '.__('message.days');
            })
            ->editColumn('ends_at', function ($query) {
                return $query->ends_at ? $query->ends_at->format('Y-m-d') : '-';
            })
            ->editColumn('status', function ($query) {
                $status = $query->status === 'active' ? 'primary' : 'warning';
                return '<span class="text-capitalize badge bg-'.$status.'">'.$query->status.'</span>';
            })
            ->editColumn('visibility', function ($query) {
                $visibility = $query->visibility === 'public' ? 'primary' : 'warning';
                return '<span class="text-capitalize badge bg-'.$visibility.'">'.$query->visibility.'</span>';
            })
            ->editColumn('created_at', function ($query) {
                return dateAgoFormate($query->created_at, true);
            })
            ->addColumn('action', function ($diet) {
                $id = $diet->id;
                return view('diet.action', compact('diet', 'id'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['action', 'status', 'visibility']);
    }

    public function query(Diet $model)
    {
        $model = Diet::query()->with(['categorydiet', 'customer:id,display_name']);
        return $this->applyScopes($model);
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')
                ->searchable(false)
                ->title(__('message.srno'))
                ->orderable(false),
            ['data' => 'title', 'name' => 'title', 'title' => __('message.title')],
            ['data' => 'customer.display_name', 'name' => 'customer.display_name', 'title' => __('message.user'), 'orderable' => false],
            ['data' => 'categorydiet.title', 'name' => 'categorydiet.title', 'title' => __('message.categorydiet'), 'orderable' => false],
            ['data' => 'calories', 'name' => 'calories', 'title' => __('message.calories')],
            ['data' => 'protein', 'name' => 'protein', 'title' => __('message.protein')],
            ['data' => 'carbs', 'name' => 'carbs', 'title' => __('message.carbs')],
            ['data' => 'fat', 'name' => 'fat', 'title' => __('message.fat')],
            ['data' => 'total_time', 'name' => 'total_time', 'title' => __('message.diet_days')],
            ['data' => 'ends_at', 'name' => 'created_at', 'title' => __('message.ends_at'), 'orderable' => false, 'searchable' => false],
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
