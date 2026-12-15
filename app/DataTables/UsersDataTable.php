<?php

namespace App\DataTables;

use App\Models\User;
use App\Traits\DataTableTrait;
use Carbon\Carbon;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class UsersDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->editColumn('display_name', function ($row) {
                $name = e($row->display_name ?: '-');
                $initial = e(mb_strtoupper(mb_substr($row->display_name ?: '?', 0, 1)));
                $url = route('users.show', $row->id);

                return '<a href="'.$url.'" class="d-inline-flex align-items-center gap-2 text-decoration-none text-body">'
                    .'<span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-dark text-warning fw-semibold" style="width:32px;height:32px;font-size:12px">'.$initial.'</span>'
                    .'<span>'.$name.'</span>'
                    .'</a>';
            })
            ->editColumn('id', fn ($row) => e((string) $row->id))
            ->addColumn('group', function ($row) {
                return e(optional($row->clientGroup)->name ?: '—');
            })
            ->editColumn('phone_number', function ($row) {
                $phone = $row->phone_number ?: '—';

                return '<span class="d-inline-flex align-items-center gap-1">'
                    .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M8.5 4h2.2l1 4.2-1.7 1.7a12 12 0 005.3 5.3l1.7-1.7 4.2 1V19a2 2 0 01-2 2A15 15 0 014 6a2 2 0 012-2z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>'
                    .e($phone)
                    .'</span>';
            })
            ->addColumn('subscription', function ($row) {
                $sub = $row->subscriptionPackage;
                if (!$sub) {
                    return '<span class="badge bg-dark text-warning px-3 py-2">'.e(__('message.no_subscription')).'</span>';
                }
                $label = data_get($sub->package_data, 'name')
                    ?: optional($sub->package)->name
                    ?: __('message.subscription');

                return '<span class="badge bg-success px-3 py-2">'.e($label).'</span>';
            })
            ->addColumn('remaining_days', function ($row) {
                $sub = $row->subscriptionPackage;
                if (!$sub || !$sub->subscription_end_date) {
                    return '0';
                }
                $end = Carbon::parse($sub->subscription_end_date)->startOfDay();
                $days = Carbon::now()->startOfDay()->diffInDays($end, false);

                return (string) max(0, $days);
            })
            ->editColumn('note', fn ($row) => e($row->note ?: '—'))
            ->editColumn('created_at', function ($row) {
                if (!$row->created_at) {
                    return '—';
                }
                $relative = Carbon::parse($row->created_at)->diffForHumans();
                $absolute = $row->created_at->format('Y/m/d h:i a');

                return '<div class="lh-sm"><div>'.e($relative).'</div>'
                    .'<small class="text-muted">'.e($absolute).'</small></div>';
            })
            ->addColumn('created_by_name', function ($row) {
                return e(optional($row->creator)->display_name ?: '—');
            })
            ->addColumn('action', function ($row) {
                return view('users.action', ['id' => $row->id, 'row' => $row])->render();
            })
            ->filterColumn('group', function ($query, $keyword) {
                $query->whereHas('clientGroup', fn ($q) => $q->where('name', 'like', "%{$keyword}%"));
            })
            ->filterColumn('created_by_name', function ($query, $keyword) {
                $query->whereHas('creator', fn ($q) => $q->where('display_name', 'like', "%{$keyword}%"));
            })
            ->orderColumn('remaining_days', false)
            ->orderColumn('subscription', false)
            ->orderColumn('group', false)
            ->addIndexColumn()
            ->rawColumns(['display_name', 'phone_number', 'subscription', 'created_at', 'action']);
    }

    public function query()
    {
        $model = User::query()
            ->where('user_type', 'user')
            ->with(['userProfile', 'clientGroup', 'creator', 'subscriptionPackage.package']);

        return $this->applyScopes($model);
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->title('#')->searchable(false)->orderable(false)->width(40),
            ['data' => 'display_name', 'name' => 'display_name', 'title' => __('message.name')],
            ['data' => 'id', 'name' => 'id', 'title' => __('message.code')],
            Column::computed('group')->title(__('message.group'))->searchable(true)->orderable(false),
            ['data' => 'phone_number', 'name' => 'phone_number', 'title' => __('message.phone')],
            Column::computed('subscription')->title(__('message.subscription'))->searchable(false)->orderable(false),
            Column::computed('remaining_days')->title(__('message.remaining_days'))->searchable(false)->orderable(false),
            ['data' => 'note', 'name' => 'note', 'title' => __('message.note')],
            ['data' => 'created_at', 'name' => 'created_at', 'title' => __('message.since')],
            Column::computed('created_by_name')->title(__('message.created_by'))->searchable(true)->orderable(false),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->title(__('message.action'))
                ->searchable(false)
                ->width(60)
                ->addClass('text-center hide-search'),
        ];
    }
}
