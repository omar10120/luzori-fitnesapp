<?php

namespace App\DataTables;

use App\Models\ClientInjury;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DataTableTrait;

class ClientInjuryDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->editColumn('client', function ($row) {
                return optional($row->client)->display_name
                    ?: optional($row->client)->email
                    ?: '-';
            })
            ->editColumn('injure', function ($row) {
                return optional($row->injure)->display_name ?: '-';
            })
            ->editColumn('reassessment_date', function ($row) {
                return $row->reassessment_date
                    ? $row->reassessment_date->format('Y-m-d')
                    : '-';
            })
            ->editColumn('reassessment_status', function ($row) {
                if (!$row->reassessment_status) {
                    return '-';
                }

                return __('message.reassessment_'.$row->reassessment_status);
            })
            ->addColumn('action', function ($row) {
                $id = $row->id;
                return view('client_injury.action', compact('row', 'id'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['action']);
    }

    public function query(ClientInjury $model)
    {
        $query = $model->newQuery()->with(['client', 'injure']);

        if ($injureId = (int) request('injure_id')) {
            $query->where('injure_id', $injureId);
        }
        if ($status = request('reassessment_status')) {
            $query->where('reassessment_status', $status);
        }
        if ($date = request('reassessment_date')) {
            $query->whereDate('reassessment_date', $date);
        }
        if ($from = request('from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = request('to')) {
            $query->whereDate('created_at', '<=', $to);
        }
        if (request()->filled('subscription_status')) {
            $sub = request('subscription_status');
            $query->whereHas('client', function ($q) use ($sub) {
                if ($sub === 'subscribed') {
                    $q->where('is_subscribe', 1);
                } elseif ($sub === 'not_subscribed') {
                    $q->where(function ($qq) {
                        $qq->where('is_subscribe', 0)->orWhereNull('is_subscribe');
                    });
                }
            });
        }

        return $query->orderByDesc('id');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->searchable(false)->title('#')->orderable(false),
            Column::computed('client')->title(__('message.user'))->searchable(false)->orderable(false),
            Column::computed('injure')->title(__('message.injures'))->searchable(false)->orderable(false),
            ['data' => 'reassessment_date', 'name' => 'reassessment_date', 'title' => __('message.reassessment_date')],
            ['data' => 'reassessment_status', 'name' => 'reassessment_status', 'title' => __('message.reassessment_status')],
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
        return 'ClientInjuries_'.date('YmdHis');
    }
}
