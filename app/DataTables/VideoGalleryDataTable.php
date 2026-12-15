<?php

namespace App\DataTables;

use App\Models\VideoGallery;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DataTableTrait;

class VideoGalleryDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->editColumn('image', function ($row) {
                $url = $row->thumbnail_url ?: asset('images/file.png');
                return '<img src="'.e($url).'" alt="" class="rounded" style="width:64px;height:48px;object-fit:cover;">';
            })
            ->editColumn('name', function ($row) {
                return $row->name ?: (__('message.exercise').' #'.$row->id);
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at
                    ? $row->created_at->format('Y/m/d h:i a')
                    : '-';
            })
            ->addColumn('action', function ($row) {
                $id = $row->id;
                return view('videogallery.action', compact('row', 'id'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['image', 'action']);
    }

    public function query(VideoGallery $model)
    {
        $query = $model->newQuery();

        if ($toolId = (int) request('tool_id')) {
            $query->whereJsonContains('equipment_ids', $toolId);
        }
        if ($muscleId = (int) request('muscle_id')) {
            $query->whereJsonContains('bodypart_ids', $muscleId);
        }

        return $query->orderByDesc('id');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->searchable(false)->title('#')->orderable(false),
            Column::computed('image')
                ->title(__('message.image'))
                ->searchable(false)
                ->orderable(false)
                ->addClass('text-center'),
            ['data' => 'name', 'name' => 'name', 'title' => __('message.name')],
            ['data' => 'created_at', 'name' => 'created_at', 'title' => __('message.created_at')],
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
        return 'ExerciseVideos_'.date('YmdHis');
    }
}
