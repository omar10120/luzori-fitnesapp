<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>{{ $workout->title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h1 { font-size: 22px; margin: 0 0 6px; }
        h2 { font-size: 15px; margin: 18px 0 8px; padding-bottom: 4px; border-bottom: 1px solid #ddd; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; background: #eee; font-size: 11px; }
        .meta { width: 100%; margin-bottom: 14px; }
        .meta td { padding: 4px 10px 4px 0; }
        table.ex { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.ex th, table.ex td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        table.ex th { background: #f5f5f5; }
        .rest { color: #888; font-style: italic; }
    </style>
</head>
<body>
    <h1>{{ $workout->title }}</h1>
    <div>
        <span class="badge">ID: {{ $workout->id }}</span>
        <span class="badge">{{ ($workout->visibility === 'public' && !$workout->user_id) ? __('message.global') : __('message.client') }}</span>
        @if($workout->price !== null)
            <span class="badge">{{ __('message.price') }}: {{ $workout->price }}</span>
        @endif
    </div>

    <table class="meta">
        <tr>
            <td><strong>{{ __('message.id') }}:</strong></td>
            <td>{{ $workout->id }}</td>
            <td><strong>{{ __('message.user') }}:</strong></td>
            <td>
                @if($workout->customer)
                    #{{ $workout->customer->id }} — {{ $workout->customer->display_name }}
                @else
                    {{ __('message.global') }}
                @endif
            </td>
        </tr>
        <tr>
            <td><strong>{{ __('message.level') }}:</strong></td>
            <td>{{ optional($workout->level)->title ?? '-' }}</td>
            <td><strong>{{ __('message.workouttype') }}:</strong></td>
            <td>{{ optional($workout->workouttype)->title ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>{{ __('message.status') }}:</strong></td>
            <td>{{ $workout->status }}</td>
            <td><strong>{{ __('message.price') }}:</strong></td>
            <td>{{ $workout->price !== null ? $workout->price : '-' }}</td>
        </tr>
    </table>

    @foreach($workout->workoutDay->sortBy('sequence') as $day)
        <h2>
            {{ $day->name ?: (__('message.day').' '.($day->sequence + 1)) }}
            @if($day->weekday)
                — {{ __('message.'.$day->weekday) }}
            @endif
        </h2>

        @if($day->is_rest)
            <p class="rest">{{ __('message.rest_day') }}</p>
        @else
            <table class="ex">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('message.exercise') }}</th>
                        <th>{{ __('message.sets') }} / {{ __('message.duration') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($day->workoutDayExercise->sortBy('sequence') as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ optional($item->videoGallery)->name ?: optional($item->exercise)->title }}</td>
                            <td>
                                @if($item->duration)
                                    {{ __('message.duration') }}: {{ $item->duration }}
                                @elseif($item->sets)
                                    @foreach($item->sets as $si => $set)
                                        <div>
                                            {{ __('message.sets') }} {{ $si + 1 }}:
                                            @if(!empty($set['reps'])) {{ __('message.reps') }} {{ $set['reps'] }} @endif
                                            @if(!empty($set['time'])) {{ __('message.time') }} {{ $set['time'] }}s @endif
                                            @if(!empty($set['weight'])) {{ __('message.weight') }} {{ $set['weight'] }} @endif
                                            @if(!empty($set['rest'])) {{ __('message.rest') }} {{ $set['rest'] }}s @endif
                                        </div>
                                    @endforeach
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3">-</td></tr>
                    @endforelse
                </tbody>
            </table>
        @endif
    @endforeach
</body>
</html>
