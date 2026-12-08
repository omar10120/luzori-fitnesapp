<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>{{ $diet->title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        h2 { font-size: 15px; margin: 18px 0 8px; border-bottom: 1px solid #ddd; padding-bottom: 4px; }
        .meta { margin-bottom: 14px; }
        .meta td { padding: 3px 10px 3px 0; }
        table.foods { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        table.foods th, table.foods td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        table.foods th { background: #f3f3f3; }
        .totals { margin-top: 16px; }
    </style>
</head>
<body>
    <h1>{{ $diet->title }}</h1>
    <table class="meta">
        <tr>
            <td><strong>{{ __('message.user') }}:</strong></td>
            <td>{{ optional($diet->customer)->display_name ?? '-' }}</td>
            <td><strong>{{ __('message.categorydiet') }}:</strong></td>
            <td>{{ optional($diet->categorydiet)->title ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>{{ __('message.diet_days') }}:</strong></td>
            <td>{{ $diet->total_time }}</td>
            <td><strong>{{ __('message.ends_at') }}:</strong></td>
            <td>{{ $diet->ends_at ? $diet->ends_at->format('Y-m-d') : '-' }}</td>
        </tr>
        <tr>
            <td><strong>{{ __('message.calories') }}:</strong></td>
            <td>{{ $diet->calories }}</td>
            <td><strong>{{ __('message.protein') }}:</strong></td>
            <td>{{ $diet->protein }}</td>
        </tr>
        <tr>
            <td><strong>{{ __('message.carbs') }}:</strong></td>
            <td>{{ $diet->carbs }}</td>
            <td><strong>{{ __('message.fat') }}:</strong></td>
            <td>{{ $diet->fat }}</td>
        </tr>
        <tr>
            <td><strong>{{ __('message.servings') }}:</strong></td>
            <td>{{ $diet->servings }}</td>
            <td><strong>{{ __('message.status') }}:</strong></td>
            <td>{{ $diet->status }}</td>
        </tr>
    </table>

    @foreach($diet->meals as $meal)
        <h2>{{ $meal->name }}</h2>
        <table class="foods">
            <thead>
                <tr>
                    <th>{{ __('message.food') }}</th>
                    <th>{{ __('message.grams_amount') }}</th>
                    <th>{{ __('message.calories') }}</th>
                    <th>{{ __('message.protein') }}</th>
                    <th>{{ __('message.carbs') }}</th>
                    <th>{{ __('message.fat') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($meal->foods as $item)
                    @php $m = $item->scaled_macros; @endphp
                    <tr>
                        <td>{{ optional($item->food)->name }}</td>
                        <td>{{ $item->grams }}</td>
                        <td>{{ $m['calories'] }}</td>
                        <td>{{ $m['protein'] }}</td>
                        <td>{{ $m['carbs'] }}</td>
                        <td>{{ $m['fat'] }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">-</td></tr>
                @endforelse
            </tbody>
        </table>
    @endforeach
</body>
</html>
