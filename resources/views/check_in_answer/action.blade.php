@php $auth_user = auth()->user(); @endphp
<div class="d-flex align-items-center justify-content-center">
    @if($auth_user->can('user-delete'))
        {{ html()->form('POST', route('check-in-answer.destroy', $id))->attribute('data--submit', 'check-in-answer'.$id)->open() }}
        {{ html()->hidden('_method', 'DELETE') }}
        <a class="btn btn-sm btn-icon btn-danger" href="javascript:void(0)" data--submit="check-in-answer{{ $id }}" data--confirmation="true" data-title="{{ __('message.delete_form_title', ['form' => __('message.answer')]) }}" data-message="{{ __('message.delete_msg') }}">
            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19.3 9.5s-.5 6.7-.8 9.6c-.2 1.3-1 2.1-2.4 2.2-2.6.1-5.2.1-7.8 0-1.3 0-2.1-.8-2.3-2.2-.3-2.9-.9-9.6-.9-9.6" stroke="currentColor" stroke-width="1.5"/><path d="M20.7 6.2H3.8" stroke="currentColor" stroke-width="1.5"/></svg>
        </a>
        {{ html()->form()->close() }}
    @endif
</div>