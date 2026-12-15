<div class="card mb-3 border-0 shadow-sm">
    <div class="card-body">
        <form method="GET" action="{{ route('check-in-question.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.question_category') }}</label>
                    <select name="label_id" class="form-control">
                        <option value="">{{ __('message.select_name', ['select' => __('message.question_category')]) }}</option>
                        @foreach($labels as $lid => $lname)
                            <option value="{{ $lid }}" @selected((int) request('label_id') === (int) $lid)>{{ $lname }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.question_type') }}</label>
                    <select name="question_type" class="form-control">
                        <option value="">{{ __('message.select_name', ['select' => __('message.question_type')]) }}</option>
                        @foreach(['text','number','radio','select','checkbox','file','date','textarea'] as $type)
                            <option value="{{ $type }}" @selected(request('question_type') === $type)>{{ strtoupper($type) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-dark btn-sm">{{ __('message.filter') }}</button>
                    <a href="{{ route('check-in-question.index') }}" class="btn btn-dark btn-sm">{{ __('message.reset') }}</a>
                </div>
            </div>
        </form>
    </div>
</div>
