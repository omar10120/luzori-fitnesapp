<?php

namespace App\DataTables;

use App\Models\CheckInLabel;
use App\Traits\DataTableTrait;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CheckInLabelDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->editColumn('name', fn ($r) => e($r->display_name))
            ->editColumn('color', function ($r) {
                $color = $r->color ?: '#FACC15';

                return '<span class="d-inline-flex align-items-center gap-2">'
                    .'<span style="display:inline-block;width:22px;height:22px;border-radius:6px;background:'.e($color).';border:1px solid #ddd"></span>'
                    .'<span>'.e($color).'</span>'
                    .'</span>';
            })
            ->addColumn('action', fn ($r) => view('check_in_label.action', ['id' => $r->id])->render())
            ->addIndexColumn()
            ->rawColumns(['action', 'color']);
    }

    public function query(CheckInLabel $model)
    {
        return $model->newQuery()->orderByDesc('id');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->title('#')->searchable(false)->orderable(false),
            Column::computed('name')->title(__('message.name'))->searchable(false)->orderable(false),
            ['data' => 'color', 'name' => 'color', 'title' => __('message.color')],
            Column::computed('action')->title(__('message.actions'))->exportable(false)->printable(false),
        ];
    }
}
