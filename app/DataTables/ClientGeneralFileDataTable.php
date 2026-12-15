<?php

namespace App\DataTables;

use App\Models\ClientGeneralFile;
use App\Traits\DataTableTrait;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ClientGeneralFileDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->editColumn('program', fn ($r) => e($r->program ?: '—'))
            ->editColumn('file_name', function ($r) {
                $media = $r->getFirstMedia('general_file');
                $name = $r->file_name ?: optional($media)->file_name ?: '—';
                if ($media) {
                    return '<a href="'.e($media->getFullUrl()).'" target="_blank">'.e($name).'</a>';
                }

                return e($name);
            })
            ->editColumn('type', fn ($r) => e($r->type ?: '—'))
            ->addColumn('created_by_name', fn ($r) => e(optional($r->creator)->display_name ?: '—'))
            ->editColumn('created_at', fn ($r) => e(optional($r->created_at)->diffForHumans() ?: '—'))
            ->editColumn('status', function ($r) {
                return '<span class="badge bg-'.($r->status === 'active' ? 'primary' : 'warning').'">'.e($r->status).'</span>';
            })
            ->addColumn('action', fn ($r) => view('client_general_file.action', ['id' => $r->id])->render())
            ->addIndexColumn()
            ->rawColumns(['action', 'file_name', 'status']);
    }

    public function query(ClientGeneralFile $model)
    {
        return $model->newQuery()->with('creator')->orderByDesc('id');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->title('#')->searchable(false)->orderable(false),
            ['data' => 'program', 'name' => 'program', 'title' => __('message.program')],
            Column::computed('file_name')->title(__('message.file'))->searchable(false)->orderable(false),
            ['data' => 'type', 'name' => 'type', 'title' => __('message.type')],
            Column::computed('created_by_name')->title(__('message.created_by'))->searchable(false)->orderable(false),
            ['data' => 'created_at', 'name' => 'created_at', 'title' => __('message.since')],
            ['data' => 'status', 'name' => 'status', 'title' => __('message.status')],
            Column::computed('action')->title(__('message.actions'))->exportable(false)->printable(false),
        ];
    }
}
