<div class="card mb-3 border-0 shadow-sm">
    <div class="card-body">
        <form method="GET" action="{{ route('videogallery.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.tools') }}</label>
                    <select name="tool_id" class="form-control select2js">
                        <option value="">{{ __('message.select_tools') }}</option>
                        @foreach($tools as $id => $title)
                            <option value="{{ $id }}" @selected((int) request('tool_id') === (int) $id)>{{ $title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('message.muscles') }}</label>
                    <select name="muscle_id" class="form-control select2js">
                        <option value="">{{ __('message.select_muscles') }}</option>
                        @foreach($muscles as $id => $title)
                            <option value="{{ $id }}" @selected((int) request('muscle_id') === (int) $id)>{{ $title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-dark">{{ __('message.filter') }}</button>
                    <a href="{{ route('videogallery.index') }}" class="btn btn-outline-secondary">{{ __('message.reset') }}</a>
                </div>
            </div>
        </form>
    </div>
</div>
