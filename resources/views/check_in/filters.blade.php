<div class="card mb-3 border-0 shadow-sm">
    <div class="card-header bg-transparent"><h5 class="mb-0">{{ __('message.check_ins_filter') }}</h5></div>
    <div class="card-body">
        <form method="GET" action="{{ route('check-in.index') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.check_in_form_name') }}</label>
                    <input type="text" name="form_name" value="{{ request('form_name') }}" class="form-control" placeholder="{{ __('message.check_in_form_name') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.question_type') }}</label>
                    <select name="question_type" class="form-control">
                        <option value="">{{ __('message.select_name', ['select' => __('message.question_type')]) }}</option>
                        <option value="text" @selected(request('question_type')==='text')>{{ __('message.qtype_text') }}</option>
                        <option value="number" @selected(request('question_type')==='number')>{{ __('message.qtype_number') }}</option>
                        <option value="select" @selected(request('question_type')==='select')>{{ __('message.qtype_select') }}</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.related_program') }}</label>
                    <select name="related_program_id" class="form-control">
                        <option value="">{{ __('message.select_name', ['select' => __('message.related_program')]) }}</option>
                        @foreach($programs as $pid => $pname)
                            <option value="{{ $pid }}" @selected((int)request('related_program_id')===(int)$pid)>{{ $pname }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-3">
                <button type="submit" class="btn btn-dark btn-sm">{{ __('message.filter') }}</button>
                <a href="{{ route('check-in.index') }}" class="btn btn-dark btn-sm">{{ __('message.reset') }}</a>
            </div>
        </form>
    </div>
</div>
