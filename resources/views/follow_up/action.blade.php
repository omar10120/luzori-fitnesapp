@php $auth_user = auth()->user(); @endphp
<div class="d-flex align-items-center justify-content-center gap-1">
    <button type="button" class="btn btn-sm btn-dark text-warning open-client-calls" data-user-id="{{ $row->user_id }}" title="{{ __('message.client_calls') }}">+</button>
    <a class="btn btn-sm btn-icon btn-success" href="tel:{{ optional($row->client)->phone_number }}" title="{{ __('message.add_call') }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M8.5 4h2.2l1 4.2-1.7 1.7a12 12 0 005.3 5.3l1.7-1.7 4.2 1V19a2 2 0 01-2 2A15 15 0 014 6a2 2 0 012-2z" stroke="currentColor" stroke-width="1.5"/></svg>
    </a>
    @if($auth_user->can('user-delete'))
        {{ html()->form('POST', route('follow-up.destroy', $id))->attribute('data--submit', 'follow-up'.$id)->open() }}
        {{ html()->hidden('_method', 'DELETE') }}
        <a class="btn btn-sm btn-icon btn-danger" href="javascript:void(0)" data--submit="follow-up{{ $id }}" data--confirmation="true"
            data-title="{{ __('message.delete_form_title', ['form' => __('message.follow_up')]) }}"
            data-message="{{ __('message.delete_msg') }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M19.3 9.5s-.5 6.7-.8 9.6c-.2 1.3-1 2.1-2.4 2.2-2.6.1-5.2.1-7.8 0-1.3 0-2.1-.8-2.3-2.2-.3-2.9-.9-9.6-.9-9.6" stroke="currentColor" stroke-width="1.5"/><path d="M20.7 6.2H3.8" stroke="currentColor" stroke-width="1.5"/></svg>
        </a>
        {{ html()->form()->close() }}
    @endif
</div>
