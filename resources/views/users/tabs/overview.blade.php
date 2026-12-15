<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('message.personal_info') }}</h5>
        <a href="{{ route('users.edit', $data->id) }}" class="btn btn-sm btn-light">{{ __('message.edit') }}</a>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><div class="text-muted small">{{ __('message.name') }}</div><div>{{ $data->display_name }}</div></div>
            <div class="col-md-4"><div class="text-muted small">{{ __('message.email') }}</div><div>{{ $data->email ?: '—' }}</div></div>
            <div class="col-md-4"><div class="text-muted small">{{ __('message.username') }}</div><div>{{ $data->username ?: '—' }}</div></div>
            <div class="col-md-4"><div class="text-muted small">{{ __('message.contact_number') }}</div><div>{{ $data->phone_number ?: 'N/A' }}</div></div>
            <div class="col-md-4"><div class="text-muted small">{{ __('message.gender') }}</div><div>{{ $data->gender ?: '—' }}</div></div>
            <div class="col-md-4"><div class="text-muted small">{{ __('message.date_of_birth') }}</div><div>{{ $data->date_of_birth ?: '—' }}</div></div>
            <div class="col-md-4"><div class="text-muted small">{{ __('message.status') }}</div><div>{{ $data->status ? __('message.active') : __('message.inactive') }}</div></div>
            <div class="col-md-4"><div class="text-muted small">{{ __('message.client_group') }}</div><div>{{ optional($data->clientGroup)->name ?: '—' }}</div></div>
            <div class="col-md-4"><div class="text-muted small">{{ __('message.client_type') }}</div><div>{{ optional($data->clientType)->name ?: '—' }}</div></div>
            <div class="col-md-12"><div class="text-muted small">{{ __('message.address') }}</div><div>{{ $data->address ?: '—' }}</div></div>
        </div>
    </div>
</div>
