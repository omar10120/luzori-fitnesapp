@php
    $auth_user = auth()->user();
    $row = $row ?? null;
    $email = $row->email ?? '';
    $username = $row->username ?? '';
    $phone = $row->phone_number ?? '';
    $credentials = trim(($email ? "Email: {$email}" : '').($username ? "\nUsername: {$username}" : '').($phone ? "\nPhone: {$phone}" : ''));
@endphp
<div class="dropdown">
    <button class="btn btn-sm btn-icon btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="5" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="19" r="2"/></svg>
    </button>
    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 py-2" style="min-width:210px">
        @if($auth_user->can('user-show'))
            <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('users.show', $id) }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M2.75 12s3.5-7.25 9.25-7.25S21.25 12 21.25 12s-3.5 7.25-9.25 7.25S2.75 12 2.75 12z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"/></svg>
                    {{ __('message.view') }}
                </a>
            </li>
        @endif
        @if($auth_user->can('user-add'))
            <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('client-reminder.create', ['user_id' => $id]) }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    {{ __('message.add_reminder') }}
                </a>
            </li>
            <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#clientNoteModal" data-user-id="{{ $id }}" data-user-name="{{ $row->display_name ?? '' }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M7 4h10a2 2 0 012 2v14l-3-2-3 2-3-2-3 2V6a2 2 0 012-2z" stroke="currentColor" stroke-width="1.5"/><path d="M9 9h6M9 13h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    {{ __('message.add_notes') }}
                </a>
            </li>
            <li>
                <form method="POST" action="{{ route('follow-up.send', $id) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="dropdown-item d-flex align-items-center gap-2 w-100 text-start border-0 bg-transparent">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.5"/><path d="M4 18c0-2.5 2.2-4.5 5-4.5M14 11h6M17 8v6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        {{ __('message.send_to_follow_up') }}
                    </button>
                </form>
            </li>
            <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#clientCallModal" data-user-id="{{ $id }}" data-user-name="{{ $row->display_name ?? '' }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M8.5 4h2.2l1 4.2-1.7 1.7a12 12 0 005.3 5.3l1.7-1.7 4.2 1V19a2 2 0 01-2 2A15 15 0 014 6a2 2 0 012-2z" stroke="currentColor" stroke-width="1.5"/></svg>
                    {{ __('message.add_call') }}
                </a>
            </li>
        @endif
        @if($auth_user->can('user-edit'))
            <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('users.edit', $id) }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M11.5 2.8H7.8C4.7 2.8 2.8 4.9 2.8 8v8.3c0 3.1 1.9 5.2 5 5.2h8.8c3.1 0 5-2.1 5-5.2v-4" stroke="currentColor" stroke-width="1.5"/><path d="M8.8 10.9L16.3 3.4c.9-.9 2.4-.9 3.4 0l1.2 1.2c.9.9.9 2.4 0 3.4L13.4 15.5c-.4.4-1 .6-1.5.6H8.1l.1-3.8c0-.6.2-1.1.6-1.5z" stroke="currentColor" stroke-width="1.5"/></svg>
                    {{ __('message.edit') }}
                </a>
            </li>
            <li>
                <form method="POST" action="{{ route('users.deactivate', $id) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="dropdown-item d-flex align-items-center gap-2 w-100 text-start border-0 bg-transparent">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><rect x="9" y="9" width="6" height="6" stroke="currentColor" stroke-width="1.5"/></svg>
                        {{ __('message.deactivate') }}
                    </button>
                </form>
            </li>
        @endif
        <li>
            <a class="dropdown-item d-flex align-items-center gap-2 copy-credentials" href="javascript:void(0)" data-credentials="{{ e($credentials) }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="8" y="8" width="12" height="12" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M4 16V6a2 2 0 012-2h10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                {{ __('message.copy_credentials') }}
            </a>
        </li>
        @if($auth_user->can('user-delete'))
            <li><hr class="dropdown-divider"></li>
            <li>
                {{ html()->form('POST', route('users.destroy', $id))->attribute('data--submit', 'user-delete'.$id)->open() }}
                {{ html()->hidden('_method', 'DELETE') }}
                <a class="dropdown-item d-flex align-items-center gap-2 text-danger" href="javascript:void(0)"
                    data--submit="user-delete{{ $id }}"
                    data--confirmation="true"
                    data-title="{{ __('message.delete_form_title', ['form' => __('message.user')]) }}"
                    data-message="{{ __('message.delete_msg') }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M19.3 9.5s-.5 6.7-.8 9.6c-.2 1.3-1 2.1-2.4 2.2-2.6.1-5.2.1-7.8 0-1.3 0-2.1-.8-2.3-2.2-.3-2.9-.9-9.6-.9-9.6" stroke="currentColor" stroke-width="1.5"/><path d="M20.7 6.2H3.8" stroke="currentColor" stroke-width="1.5"/></svg>
                    {{ __('message.delete') }}
                </a>
                {{ html()->form()->close() }}
            </li>
        @endif
    </ul>
</div>
