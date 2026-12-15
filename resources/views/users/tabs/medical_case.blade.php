<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('message.medical_case') }}</h5>
        <a href="{{ route('client-check-in.quick', ['user_id' => $data->id, 'go' => 1]) }}" class="btn btn-sm btn-dark text-warning">+ {{ __('message.add_medical_case') }}</a>
    </div>
    <div class="card-body">
        @forelse(($medicalCases ?? collect()) as $case)
            <div class="border rounded-3 p-3 mb-2">
                <div class="d-flex justify-content-between">
                    <strong>{{ optional($case->created_at)->format('Y-m-d H:i') }}</strong>
                    @if($case->added_to_whatsapp)
                        <span class="badge bg-success">WhatsApp</span>
                    @endif
                </div>
                <div class="mt-2">{{ $case->note ?: '—' }}</div>
                @if($case->doctor_note)
                    <div class="mt-2 small">{!! $case->doctor_note !!}</div>
                @endif
                <div class="small text-muted mt-2">
                    {{ __('message.reassessment_date') }}: {{ optional($case->reassessment_date)->format('Y-m-d') ?: '—' }}
                    · {{ __('message.drugs') }}: {{ $case->drugs ?: '—' }}
                </div>
            </div>
        @empty
            <div class="text-center text-muted py-5">{{ __('message.no_data_yet') }}</div>
        @endforelse
    </div>
</div>
