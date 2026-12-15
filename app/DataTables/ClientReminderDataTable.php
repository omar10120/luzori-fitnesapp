<?php

namespace App\DataTables;

use App\Models\ClientReminder;
use App\Traits\DataTableTrait;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ClientReminderDataTable extends DataTable
{
    use DataTableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->editColumn('client', function ($row) {
                return optional($row->client)->display_name ?: '-';
            })
            ->editColumn('client_code', function ($row) {
                return optional($row->client)->username
                    ?: optional($row->client)->id
                    ?: '-';
            })
            ->editColumn('schedule_type', function ($row) {
                return __('message.schedule_'.$row->schedule_type);
            })
            ->editColumn('reminder_date', function ($row) {
                return $row->reminder_date ? $row->reminder_date->format('Y-m-d') : '-';
            })
            ->editColumn('reminder_time', function ($row) {
                return $row->reminder_time ? substr((string) $row->reminder_time, 0, 5) : '-';
            })
            ->editColumn('repeat_every', function ($row) {
                return __('message.repeat_'.$row->repeat_every);
            })
            ->editColumn('special_list', function ($row) {
                return $row->special_list ?: '-';
            })
            ->editColumn('note', function ($row) {
                return $row->note ? \Illuminate\Support\Str::limit($row->note, 40) : '-';
            })
            ->editColumn('status', function ($row) {
                $map = [
                    'pending' => 'warning',
                    'done' => 'success',
                    'cancelled' => 'secondary',
                ];
                $color = $map[$row->status] ?? 'primary';

                return '<span class="badge bg-'.$color.'">'.__('message.reminder_'.$row->status).'</span>';
            })
            ->editColumn('assignee', function ($row) {
                return optional($row->assignee)->display_name ?: '-';
            })
            ->editColumn('creator', function ($row) {
                return optional($row->creator)->display_name ?: '-';
            })
            ->addColumn('action', function ($row) {
                $id = $row->id;

                return view('client_reminder.action', compact('row', 'id'))->render();
            })
            ->addIndexColumn()
            ->rawColumns(['action', 'status']);
    }

    public function query(ClientReminder $model)
    {
        $query = $model->newQuery()->with(['client', 'assignee', 'creator']);

        if ($date = request('reminder_date')) {
            $query->whereDate('reminder_date', $date);
        }
        if ($assignedTo = (int) request('assigned_to')) {
            $query->where('assigned_to', $assignedTo);
        }
        if ($status = request('status')) {
            $query->where('status', $status);
        }
        if ($special = request('special_list')) {
            $query->where('special_list', $special);
        }

        $range = request('date_range', 'upcoming');
        if ($range === 'upcoming') {
            $query->whereDate('reminder_date', '>=', now()->toDateString());
        } elseif ($range === 'past') {
            $query->whereDate('reminder_date', '<', now()->toDateString());
        }

        return $query->orderBy('reminder_date')->orderBy('reminder_time');
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->searchable(false)->title('#')->orderable(false),
            Column::computed('client')->title(__('message.user'))->searchable(false)->orderable(false),
            Column::computed('client_code')->title(__('message.client_code'))->searchable(false)->orderable(false),
            ['data' => 'schedule_type', 'name' => 'schedule_type', 'title' => __('message.schedule_type')],
            ['data' => 'reminder_date', 'name' => 'reminder_date', 'title' => __('message.date')],
            ['data' => 'reminder_time', 'name' => 'reminder_time', 'title' => __('message.time')],
            ['data' => 'repeat_every', 'name' => 'repeat_every', 'title' => __('message.repeat_every')],
            ['data' => 'special_list', 'name' => 'special_list', 'title' => __('message.special_lists')],
            ['data' => 'note', 'name' => 'note', 'title' => __('message.note')],
            ['data' => 'status', 'name' => 'status', 'title' => __('message.status')],
            Column::computed('assignee')->title(__('message.assign_to'))->searchable(false)->orderable(false),
            Column::computed('creator')->title(__('message.created_by'))->searchable(false)->orderable(false),
            Column::computed('action')->exportable(false)->printable(false)->title(__('message.action'))->addClass('text-center'),
        ];
    }
}
