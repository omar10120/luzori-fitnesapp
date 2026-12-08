@if(count($data) > 0)
    @foreach ($data as $diet)
        <tr>
            <td>{{ $diet->title }}</td>
            <td>{{ $diet->total_time }} {{ __('message.days') }}</td>
            <td>{{ $diet->ends_at ? $diet->ends_at->format('Y-m-d') : '-' }}</td>
            <td>{{ $diet->calories }}</td>
            <td>
                <div class="d-flex align-items-center">
                    @can('diet-list')
                        <a class="btn btn-sm btn-icon btn-info me-1" href="{{ route('diet.pdf', $diet->id) }}" title="{{ __('message.export_pdf') }}">
                            <svg width="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6z" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M14 2v6h6" stroke="currentColor" stroke-width="1.5"/>
                            </svg>
                        </a>
                    @endcan
                    @can('diet-edit')
                        <a class="btn btn-sm btn-icon btn-success me-1" href="{{ route('diet.edit', $diet->id) }}" title="{{ __('message.update_form_title', ['form' => __('message.diet')]) }}">
                            <svg width="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.5 2.8H7.8C4.7 2.8 2.8 4.9 2.8 8v8.3c0 3.1 1.9 5.2 5 5.2h8.8c3.1 0 5-2.1 5-5.2v-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M8.8 10.9L16.3 3.4c.9-.9 2.4-.9 3.4 0l1.2 1.2c.9.9.9 2.4 0 3.4L13.4 15.5c-.4.4-1 .6-1.5.6H8.1l.1-3.8c0-.6.2-1.1.6-1.5z" stroke="currentColor" stroke-width="1.5"/>
                            </svg>
                        </a>
                    @endcan
                    @can('diet-delete')
                        {{ html()->form('POST', route('diet.destroy', $diet->id))->attribute('data--submit', 'user-diet-delete'.$diet->id)->open() }}
                        {{ html()->hidden('_method', 'DELETE') }}
                        <a class="btn btn-sm btn-icon btn-danger" href="javascript:void(0)"
                            data--submit="user-diet-delete{{ $diet->id }}"
                            data--confirmation="true"
                            data-title="{{ __('message.delete_form_title', ['form' => __('message.diet')]) }}"
                            data-message="{{ __('message.delete_msg') }}">
                            <svg width="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                <path d="M19.3 9.5s-.5 6.7-.8 9.6c-.2 1.3-1 2.1-2.4 2.2-2.6.1-5.2.1-7.8 0-1.3 0-2.1-.8-2.3-2.2-.3-2.9-.9-9.6-.9-9.6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M20.7 6.2H3.8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M17.4 6.2c-.8 0-1.5-.6-1.6-1.3l-.2-1.2c-.2-.6-.7-1-1.3-1H10.1c-.6 0-1.1.4-1.3 1l-.2 1.2c-.2.7-.8 1.3-1.6 1.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </a>
                        {{ html()->form()->close() }}
                    @endcan
                </div>
            </td>
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="5">
            {{ __('message.not_found_entry', ['name' => __('message.diet')]) }}
        </td>
    </tr>
@endif
