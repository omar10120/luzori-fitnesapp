<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('message.resistances_plans') }}</h5>
        <a href="{{ route('add.assignworkout', $data->id) }}" class="btn btn-sm btn-dark text-warning">+ {{ __('message.create_resistance') }}</a>
    </div>
    <div class="card-body" id="workout-data">
        <div class="text-muted text-center py-4">{{ __('message.loading') }}...</div>
    </div>
</div>
<script>$(function(){ getAssignList('workout'); });</script>
