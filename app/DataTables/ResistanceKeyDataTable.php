<?php

namespace App\DataTables;

use App\Models\ResistanceKey;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DataTableTrait;

class ResistanceKeyDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->editColumn('value', function ($row) {
                $text = (string) $row->value;
                if (mb_strlen($text) > 120) {
                    return e(mb_substr($text, 0, 120)).'…';
                }
                return e($text);
            })
            ->addColumn('action', function ($row) {
                $id = $row->id;
                return view('resistance_key.action', compact('row', 'id'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['action', 'value']);
    }

    public function query(ResistanceKey $model)
    {
        return $model->newQuery()->orderByDesc('id');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')
                ->searchable(false)
                ->title('#')
                ->orderable(false),
            ['data' => 'name', 'name' => 'name', 'title' => __('message.workout_key')],
            ['data' => 'value', 'name' => 'value', 'title' => __('message.workout_key_value')],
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
        return 'ResistanceKeys_'.date('YmdHis');
    }
}
