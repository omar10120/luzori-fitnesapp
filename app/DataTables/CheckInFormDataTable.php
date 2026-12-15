<?php

namespace App\DataTables;

use App\Models\CheckInForm;
use App\Traits\DataTableTrait;
use Carbon\Carbon;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CheckInFormDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->editColumn('language', function ($r) {
                return '<span class="badge rounded-pill" style="background:#f9a8d4;color:#831843">'.e(strtolower($r->language)).'</span>';
            })
            ->addColumn('questions_count', function ($r) {
                return '<span class="badge rounded-pill" style="background:#facc15;color:#422006">'.(int) $r->questions_count.'</span>';
            })
            ->editColumn('type', function ($r) {
                $name = optional($r->type)->display_name;
                if (!$name) {
                    return '-';
                }

                return '<span class="badge rounded-pill" style="background:#93c5fd;color:#1e3a8a">'.e($name).'</span>';
            })
            ->addColumn('since', function ($r) {
                if (!$r->created_at) {
                    return '-';
                }
                $relative = Carbon::parse($r->created_at)->diffForHumans();
                $absolute = Carbon::parse($r->created_at)->format('Y-m-d H:i');

                return '<div>'.e($relative).'</div><small class="text-muted">'.e($absolute).'</small>';
            })
            ->addColumn('action', fn ($r) => view('check_in_form.action', ['id' => $r->id])->render())
            ->addIndexColumn()
            ->rawColumns(['action', 'language', 'questions_count', 'type', 'since']);
    }

    public function query(CheckInForm $model)
    {
        $q = $model->newQuery()->with('type')->withCount('questions');
        if ($name = request('name')) {
            $q->where('name', 'like', '%'.$name.'%');
        }
        if ($lang = request('language')) {
            $q->where('language', $lang);
        }
        if ($typeId = (int) request('check_in_type_id')) {
            $q->where('check_in_type_id', $typeId);
        }

        return $q->orderByDesc('id');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->title('#')->searchable(false)->orderable(false),
            ['data' => 'name', 'name' => 'name', 'title' => __('message.name')],
            ['data' => 'language', 'name' => 'language', 'title' => __('message.language')],
            Column::computed('questions_count')->title(__('message.questions_count'))->searchable(false)->orderable(false),
            Column::computed('type')->title(__('message.type'))->searchable(false)->orderable(false),
            Column::computed('since')->title(__('message.since'))->searchable(false)->orderable(false),
            Column::computed('action')->title(__('message.action'))->exportable(false)->printable(false),
        ];
    }
}
