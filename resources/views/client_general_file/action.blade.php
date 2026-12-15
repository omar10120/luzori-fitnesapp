@php $auth_user = auth()->user(); @endphp
<div class="d-flex align-items-center justify-content-center">
    @if($auth_user->can('user-edit'))
        <a class="btn btn-sm btn-icon btn-success me-2" href="{{ route('client-general-file.edit', $id) }}" title="{{ __('message.update_form_title', ['form' => __('message.client_general_file')]) }}">
            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.5 2.8H7.8C4.7 2.8 2.8 4.9 2.8 8v8.3c0 3.1 1.9 5.2 5 5.2h8.8c3.1 0 5-2.1 5-5.2v-4" stroke="currentColor" stroke-width="1.5"/><path d="M8.8 10.9L16.3 3.4c.9-.9 2.4-.9 3.4 0l1.2 1.2c.9.9.9 2.4 0 3.4L13.4 15.5c-.4.4-1 .6-1.5.6H8.1l.1-3.8c0-.6.2-1.1.6-1.5z" stroke="currentColor" stroke-width="1.5"/></svg>
        </a>
    @endif
    @if($auth_user->can('user-delete'))
        {{ html()->form('POST', route('client-general-file.destroy', $id))->attribute('data--submit', 'client-general-file'.$id)->open() }}
        {{ html()->hidden('_method', 'DELETE') }}
        <a class="btn btn-sm btn-icon btn-danger" href="javascript:void(0)" data--submit="client-general-file{{ $id }}" data--confirmation="true" data-title="{{ __('message.delete_form_title', ['form' => __('message.client_general_file')]) }}" data-message="{{ __('message.delete_msg') }}">
            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19.3 9.5s-.5 6.7-.8 9.6c-.2 1.3-1 2.1-2.4 2.2-2.6.1-5.2.1-7.8 0-1.3 0-2.1-.8-2.3-2.2-.3-2.9-.9-9.6-.9-9.6" stroke="currentColor" stroke-width="1.5"/><path d="M20.7 6.2H3.8" stroke="currentColor" stroke-width="1.5"/></svg>
        </a>
        {{ html()->form()->close() }}
    @endif
</div>
