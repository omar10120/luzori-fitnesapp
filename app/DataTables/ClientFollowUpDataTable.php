<?php

namespace App\DataTables;

use App\Models\ClientFollowUp;
use App\Traits\DataTableTrait;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ClientFollowUpDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->editColumn('user_id', function ($row) {
                $name = e(optional($row->client)->display_name ?: '-');
                $initial = e(mb_strtoupper(mb_substr(optional($row->client)->display_name ?: '?', 0, 1)));
                $url = route('users.show', $row->user_id);

                return '<a href="'.$url.'" class="d-inline-flex align-items-center gap-2 text-decoration-none text-body">'
                    .'<span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-warning text-dark fw-semibold" style="width:32px;height:32px;font-size:12px">'.$initial.'</span>'
                    .'<span>'.$name.'</span>'
                    .'</a>';
            })
            ->addColumn('group', fn ($row) => e(optional(optional($row->client)->clientGroup)->name ?: '—'))
            ->addColumn('phone', function ($row) {
                return e(optional($row->client)->phone_number ?: '—');
            })
            ->addColumn('subscription', function ($row) {
                $sub = optional($row->client)->subscriptionPackage;
                if (!$sub) {
                    return '<span class="badge bg-dark text-warning px-3 py-2">'.e(__('message.no_subscription')).'</span>';
                }
                $label = data_get($sub->package_data, 'name') ?: optional($sub->package)->name ?: __('message.subscription');

                return '<span class="badge bg-success px-3 py-2">'.e($label).'</span>';
            })
            ->editColumn('contact_method', function ($row) {
                $map = [
                    'call' => __('message.contact_call'),
                    'whatsapp' => __('message.contact_whatsapp'),
                    'sms' => __('message.contact_sms'),
                    'email' => __('message.contact_email'),
                    'other' => __('message.contact_other'),
                ];

                return e($map[$row->contact_method] ?? ($row->contact_method ?: '—'));
            })
            ->editColumn('status', function ($row) {
                $map = [
                    'waiting' => __('message.follow_up_waiting'),
                    'contacted' => __('message.follow_up_contacted'),
                    'done' => __('message.follow_up_done'),
                    'cancelled' => __('message.follow_up_cancelled'),
                ];

                return e($map[$row->status] ?? $row->status);
            })
            ->editColumn('last_contact_at', function ($row) {
                if (!$row->last_contact_at) {
                    return '—';
                }
                $relative = dateAgoFormate($row->last_contact_at);
                $absolute = $row->last_contact_at->format('Y-m-d h:i a');

                return '<div class="lh-sm"><div>'.e($relative).'</div><small class="text-muted">'.e($absolute).'</small></div>';
            })
            ->editColumn('mobile_device', fn ($row) => e($row->mobile_device ?: '—'))
            ->editColumn('minutes', fn ($row) => e($row->minutes !== null ? (string) $row->minutes : '—'))
            ->addColumn('agent_name', fn ($row) => e(optional($row->agent)->display_name ?: '—'))
            ->editColumn('note', fn ($row) => e($row->note ?: '—'))
            ->addColumn('action', fn ($row) => view('follow_up.action', ['id' => $row->id, 'row' => $row])->render())
            ->addIndexColumn()
            ->rawColumns(['user_id', 'subscription', 'last_contact_at', 'action']);
    }

    public function query(ClientFollowUp $model)
    {
        $query = $model->newQuery()
            ->with(['client.clientGroup', 'client.subscriptionPackage.package', 'agent'])
            ->orderByDesc('id');

        if (request()->filled('contact_method')) {
            $query->where('contact_method', request('contact_method'));
        }
        if (request()->filled('status')) {
            $query->where('status', request('status'));
        }
        if (request()->filled('contact_date_from')) {
            $query->whereDate('last_contact_at', '>=', request('contact_date_from'));
        }
        if (request()->filled('contact_date_to')) {
            $query->whereDate('last_contact_at', '<=', request('contact_date_to'));
        }
        if (request()->filled('client_group_id')) {
            $query->whereHas('client', fn ($q) => $q->where('client_group_id', request('client_group_id')));
        }
        if (request()->filled('subscription_status')) {
            if (request('subscription_status') === 'active') {
                $query->whereHas('client.subscriptionPackage');
            } elseif (request('subscription_status') === 'none') {
                $query->whereDoesntHave('client.subscriptionPackage');
            }
        }

        return $query;
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->title('#')->searchable(false)->orderable(false),
            ['data' => 'user_id', 'name' => 'user_id', 'title' => __('message.name')],
            Column::computed('group')->title(__('message.group'))->searchable(false)->orderable(false),
            Column::computed('phone')->title(__('message.phone'))->searchable(false)->orderable(false),
            Column::computed('subscription')->title(__('message.subscription'))->searchable(false)->orderable(false),
            ['data' => 'note', 'name' => 'note', 'title' => __('message.note')],
            ['data' => 'contact_method', 'name' => 'contact_method', 'title' => __('message.contact_method')],
            ['data' => 'status', 'name' => 'status', 'title' => __('message.status')],
            ['data' => 'last_contact_at', 'name' => 'last_contact_at', 'title' => __('message.last_contact_date')],
            ['data' => 'mobile_device', 'name' => 'mobile_device', 'title' => __('message.mobile_device')],
            ['data' => 'minutes', 'name' => 'minutes', 'title' => __('message.min')],
            Column::computed('agent_name')->title(__('message.agent_name'))->searchable(false)->orderable(false),
            Column::computed('action')->title(__('message.actions'))->exportable(false)->printable(false),
        ];
    }
}
