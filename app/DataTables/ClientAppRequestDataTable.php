<?php

namespace App\DataTables;

use App\Models\ClientAppRequest;
use App\Traits\DataTableTrait;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ClientAppRequestDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        $type = request('request_type', 'workout');

        $dt = datatables()->eloquent($query)
            ->editColumn('user_id', fn ($r) => e(optional($r->client)->display_name ?: '—'))
            ->addColumn('group', fn ($r) => e(optional(optional($r->client)->clientGroup)->name ?: '—'))
            ->addColumn('subscription', function ($r) {
                $sub = optional($r->client)->subscriptionPackage;
                if (!$sub) {
                    return '<span class="badge bg-dark text-warning">'.e(__('message.no_subscription')).'</span>';
                }
                $label = data_get($sub->package_data, 'name') ?: optional($sub->package)->name ?: __('message.subscription');

                return '<span class="badge bg-success">'.e($label).'</span>';
            })
            ->editColumn('reason', fn ($r) => e($r->reason ?: ($r->note ?: '—')))
            ->editColumn('created_at', function ($r) {
                return e(optional($r->created_at)->diffForHumans() ?: '—');
            })
            ->editColumn('status', function ($r) {
                $map = [
                    'pending' => __('message.reminder_pending'),
                    'approved' => __('message.approved'),
                    'rejected' => __('message.rejected'),
                    'done' => __('message.reminder_done'),
                ];

                return e($map[$r->status] ?? $r->status);
            })
            ->addColumn('mark_as_read', function ($r) {
                if ($r->is_read) {
                    return '<span class="badge bg-secondary">'.e(__('message.read')).'</span>';
                }

                return '<form method="POST" action="'.route('client-app-request.mark-read', $r->id).'" class="d-inline">'
                    .csrf_field()
                    .'<button type="submit" class="btn btn-sm btn-dark text-warning">'.e(__('message.mark_as_read')).'</button>'
                    .'</form>';
            })
            ->editColumn('exercise_name', fn ($r) => e($r->exercise_name ?: '—'))
            ->editColumn('workout_ref', fn ($r) => e($r->workout_ref ?: '—'))
            ->editColumn('meal_name', fn ($r) => e($r->meal_name ?: '—'))
            ->addColumn('action', fn ($r) => view('client_app_request.action', ['id' => $r->id, 'row' => $r])->render())
            ->addIndexColumn()
            ->rawColumns(['action', 'subscription', 'mark_as_read']);

        return $dt;
    }

    public function query(ClientAppRequest $model)
    {
        $query = $model->newQuery()
            ->with(['client.clientGroup', 'client.subscriptionPackage.package'])
            ->orderByDesc('id');

        $type = request('request_type');
        if (in_array($type, ['workout', 'diet'], true)) {
            $query->where('request_type', $type);
        }

        if (request()->filled('user_id')) {
            $query->where('user_id', request('user_id'));
        }
        if (request()->filled('status')) {
            $query->where('status', request('status'));
        }
        if (request()->filled('client_group_id')) {
            $query->whereHas('client', fn ($q) => $q->where('client_group_id', request('client_group_id')));
        }
        if (request()->filled('from')) {
            $query->whereDate('created_at', '>=', request('from'));
        }
        if (request()->filled('to')) {
            $query->whereDate('created_at', '<=', request('to'));
        }
        if (request()->filled('q')) {
            $term = request('q');
            $query->where(function ($q) use ($term) {
                $q->where('exercise_name', 'like', "%{$term}%")
                    ->orWhere('meal_name', 'like', "%{$term}%")
                    ->orWhere('reason', 'like', "%{$term}%")
                    ->orWhere('note', 'like', "%{$term}%")
                    ->orWhereHas('client', function ($c) use ($term) {
                        $c->where('display_name', 'like', "%{$term}%")
                            ->orWhere('phone_number', 'like', "%{$term}%")
                            ->orWhere('id', $term);
                    });
            });
        }

        return $query;
    }

    protected function getColumns()
    {
        $type = request('request_type', 'workout');

        if ($type === 'diet') {
            return [
                Column::make('DT_RowIndex')->title('#')->searchable(false)->orderable(false),
                ['data' => 'meal_name', 'name' => 'meal_name', 'title' => __('message.meal')],
                ['data' => 'user_id', 'name' => 'user_id', 'title' => __('message.user')],
                Column::computed('group')->title(__('message.group'))->searchable(false)->orderable(false),
                Column::computed('subscription')->title(__('message.subscription'))->searchable(false)->orderable(false),
                ['data' => 'status', 'name' => 'status', 'title' => __('message.status')],
                ['data' => 'reason', 'name' => 'reason', 'title' => __('message.reason')],
                ['data' => 'created_at', 'name' => 'created_at', 'title' => __('message.since')],
                Column::computed('mark_as_read')->title(__('message.mark_as_read'))->searchable(false)->orderable(false),
                Column::computed('action')->title(__('message.actions'))->exportable(false)->printable(false),
            ];
        }

        return [
            Column::make('DT_RowIndex')->title('#')->searchable(false)->orderable(false),
            ['data' => 'exercise_name', 'name' => 'exercise_name', 'title' => __('message.exercise')],
            ['data' => 'user_id', 'name' => 'user_id', 'title' => __('message.user')],
            Column::computed('group')->title(__('message.group'))->searchable(false)->orderable(false),
            Column::computed('subscription')->title(__('message.subscription'))->searchable(false)->orderable(false),
            ['data' => 'reason', 'name' => 'reason', 'title' => __('message.reason')],
            ['data' => 'created_at', 'name' => 'created_at', 'title' => __('message.since')],
            Column::computed('mark_as_read')->title(__('message.mark_as_read'))->searchable(false)->orderable(false),
            ['data' => 'workout_ref', 'name' => 'workout_ref', 'title' => __('message.workout')],
            Column::computed('action')->title(__('message.actions'))->exportable(false)->printable(false),
        ];
    }
}
