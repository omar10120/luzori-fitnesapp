<div class="card mb-3 border-0 shadow-sm">
    <div class="card-body">
        <form method="GET" action="{{ route('check-in-answer.index') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.check_in') }}</label>
                    <input type="text" name="check_in" value="{{ request('check_in') }}" class="form-control" placeholder="{{ __('message.check_in') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.form') }}</label>
                    <input type="text" name="form" value="{{ request('form') }}" class="form-control" placeholder="{{ __('message.form') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.question') }}</label>
                    <input type="text" name="question" value="{{ request('question') }}" class="form-control" placeholder="{{ __('message.question') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.submitted_date_from') }}</label>
                    <input type="date" name="submitted_from" value="{{ request('submitted_from') }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.submitted_date_to') }}</label>
                    <input type="date" name="submitted_to" value="{{ request('submitted_to') }}" class="form-control">
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-3">
                <button type="submit" class="btn btn-dark btn-sm">{{ __('message.filter') }}</button>
                <a href="{{ route('check-in-answer.export', request()->query()) }}" class="btn btn-dark btn-sm">{{ __('message.export') }}</a>
                <a href="{{ route('check-in-answer.index') }}" class="btn btn-dark btn-sm">{{ __('message.reset') }}</a>
            </div>
        </form>
    </div>
</div>
