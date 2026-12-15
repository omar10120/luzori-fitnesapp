<div class="card mb-3 border-0 shadow-sm">
    <div class="card-header bg-transparent">
        <h5 class="mb-0">{{ __('message.filters') }}</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ $filterAction }}">
            <div class="row g-3">
                @if(in_array($planType, ['fitness', 'mobility'], true))
                    <div class="col-md-3">
                        <label class="form-label">{{ __('message.categories') }}</label>
                        <select name="category_id" class="form-control">
                            <option value="">{{ __('message.select_name', ['select' => __('message.categories')]) }}</option>
                            @foreach($categories as $id => $name)
                                <option value="{{ $id }}" @selected((int) request('category_id') === (int) $id)>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('message.set_free') }}</label>
                        <select name="is_free" class="form-control">
                            <option value="">{{ __('message.all') }}</option>
                            <option value="1" @selected(request('is_free') === '1')>{{ __('message.yes') }}</option>
                            <option value="0" @selected(request('is_free') === '0')>{{ __('message.no') }}</option>
                        </select>
                    </div>
                @endif
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.status') }}</label>
                    <select name="status" class="form-control">
                        <option value="">{{ __('message.all') }}</option>
                        <option value="active" @selected(request('status') === 'active')>{{ __('message.active') }}</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>{{ __('message.inactive') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('message.user') }}</label>
                    <select name="user_id" class="form-control select2js">
                        <option value="">{{ __('message.select_name', ['select' => __('message.user')]) }}</option>
                        @foreach($clients as $id => $name)
                            <option value="{{ $id }}" @selected((int) request('user_id') === (int) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-3">
                <button type="submit" class="btn btn-dark btn-sm">{{ __('message.filter') }}</button>
                <a href="{{ $filterAction }}" class="btn btn-dark btn-sm">{{ __('message.reset') }}</a>
            </div>
        </form>
    </div>
</div>
