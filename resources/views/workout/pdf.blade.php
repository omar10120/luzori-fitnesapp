@php
    $client = $workout->customer;
    $clientName = $client->display_name ?? $client->first_name ?? '—';
    $clientCode = $client->id ?? $workout->id;
    $brand = $brandName ?? (optional(appSettingData('get'))->site_name ?: 'Train7');
    $days = $workout->workoutDay->sortBy('sequence')->values();
    $weekdays = ['saturday','sunday','monday','tuesday','wednesday','thursday','friday'];
    $dayByWeekday = [];
    foreach ($days as $d) {
        if ($d->weekday) {
            $dayByWeekday[strtolower($d->weekday)] = $d;
        }
    }
    $pdfImg = function ($model, $collection) {
        if (!$model) {
            return null;
        }
        $media = $model->getFirstMedia($collection);
        if ($media && file_exists($media->getPath())) {
            $mime = $media->mime_type ?: 'image/png';
            return 'data:'.$mime.';base64,'.base64_encode(file_get_contents($media->getPath()));
        }
        return null;
    };
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>{{ $workout->title }}</title>
    <style>
        @page { margin: 0; }
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; color: #1a1a1a; margin: 0; padding: 0; font-size: 12px; }
        .page { page-break-after: always; position: relative; width: 100%; min-height: 100%; }
        .page:last-child { page-break-after: auto; }
        .cover {
            background: #6e6e6e; color: #fff; min-height: 100vh; padding: 48px 40px;
        }
        .cover-top { width: 100%; }
        .cover-top td { vertical-align: top; color: #fff; font-size: 16px; }
        .cover-line { border-top: 2px solid #fff; margin: 120px 0 180px; }
        .cover-brand { font-size: 42px; font-weight: bold; line-height: 1.1; }
        .cover-sub { font-size: 18px; margin-top: 6px; }
        .cover-logo { margin-top: 28px; }
        .cover-logo img { height: 54px; }
        .content { padding: 36px 40px; }
        .rtl-title { text-align: right; font-size: 28px; font-weight: bold; margin: 0 0 18px; }
        .ltr-title { text-align: left; direction: ltr; font-size: 28px; font-weight: bold; margin: 0 0 18px; }
        .std-table { width: 100%; border-collapse: collapse; }
        .std-table td { border-bottom: 1px solid #ddd; vertical-align: top; padding: 14px 12px; }
        .std-label {
            width: 110px; background: #111; color: #fff; text-align: center;
            font-weight: bold; font-size: 14px; vertical-align: middle !important;
        }
        .std-body { text-align: right; font-size: 13px; line-height: 1.7; }
        .notes-page { min-height: 100vh; }
        .schedule { width: 100%; border-collapse: collapse; direction: ltr; }
        .schedule td {
            border-bottom: 1px solid #222; padding: 16px 10px; font-size: 15px;
        }
        .schedule .day { width: 35%; font-weight: bold; }
        .day-cover {
            background: #4f4f4f; color: #fff; min-height: 100vh;
            text-align: center; padding-top: 42%;
        }
        .day-cover h1 { font-size: 48px; margin: 0; font-weight: bold; }
        .ex-block { margin-bottom: 28px; page-break-inside: avoid; }
        .ex-title { font-size: 16px; font-weight: bold; margin: 0 0 10px; direction: ltr; text-align: left; }
        .ex-title .play { color: #111; font-size: 14px; margin-left: 6px; }
        .ex-imgs { width: 100%; margin-bottom: 10px; }
        .ex-imgs td { width: 50%; padding: 0 4px; }
        .ex-imgs img { width: 100%; height: 160px; object-fit: cover; border: 1px solid #eee; }
        .metrics { width: 100%; direction: ltr; text-align: left; margin-top: 6px; }
        .metrics td { width: 33%; padding: 4px 0; }
        .metrics .label { font-weight: bold; font-size: 13px; }
        .metrics .value { font-size: 13px; margin-top: 2px; }
        .hr { border-top: 1.5px solid #222; margin-top: 14px; }
        .footer-note { margin-top: 28px; text-align: right; font-size: 12px; line-height: 1.8; color: #333; }
        a { text-decoration: none; color: inherit; }
    </style>
</head>
<body>

{{-- Cover --}}
<div class="page cover">
    <table class="cover-top">
        <tr>
            <td style="text-align:left;direction:ltr">Name: {{ $clientName }}</td>
            <td style="text-align:right;direction:ltr">Code: {{ $clientCode }}</td>
        </tr>
    </table>
    <div class="cover-line"></div>
    <div class="cover-brand">{{ $brand }}</div>
    <div class="cover-sub">Workout</div>
    <div class="cover-logo">
        @if(!empty($logoData))
            <img src="{{ $logoData }}" alt="Train7">
        @else
            <strong style="font-size:22px">Train7</strong>
        @endif
    </div>
</div>

{{-- معايير التمرين --}}
<div class="page content">
    <div class="rtl-title">معايير التمرين</div>
    <table class="std-table">
        <tr>
            <td class="std-label">المجموعات</td>
            <td class="std-body">المجاميع المطلوبة منك لكل عضلة</td>
        </tr>
        <tr>
            <td class="std-label">العدات</td>
            <td class="std-body">العدات المطلوبة منك في المجموعة الواحدة</td>
        </tr>
        <tr>
            <td class="std-label">RPE</td>
            <td class="std-body">
                هشرحها لك بطريقة بسيطة هي عبارة عن شدة التمرين.<br>
                طيب 10 او 9 او 8 او 7 معناها ايه؟
                <ul style="margin:8px 0 8px 0;padding-right:18px;">
                    <li>9 يعني 90% من جهدك في التمرين يعني ماتجبش اخر عدة</li>
                    <li>8 يعني 80% من جهدك في التمرين يعني تسيب عدتين</li>
                </ul>
                هيفيدك بايه لما تتمرن بالنظام دا؟
                <ul style="margin:8px 0 0 0;padding-right:18px;">
                    <li>الاستشفاء بتاعك هيكون اسرع</li>
                    <li>مش هتحس بالام في مفاصلك زي الاول</li>
                </ul>
            </td>
        </tr>
    </table>
</div>

{{-- ملحوظات --}}
<div class="page content notes-page">
    <div class="rtl-title">ملحوظات</div>
    <div style="min-height:420px;border:1px solid #eee;padding:16px;text-align:right;line-height:1.8;">
        {!! nl2br(e($workout->description ?: '')) !!}
    </div>
</div>

{{-- Schedule --}}
<div class="page content">
    <div class="ltr-title">Schedule</div>
    <table class="schedule">
        @foreach($weekdays as $wd)
            @php
                $mapped = $dayByWeekday[$wd] ?? null;
                if (!$mapped) {
                    // fallback by order
                    $idx = array_search($wd, $weekdays, true);
                    $mapped = $days[$idx] ?? null;
                }
                $label = 'Rest';
                if ($mapped && !$mapped->is_rest) {
                    $n = $mapped->sequence_day ?: (($mapped->sequence ?? 0) + 1);
                    $label = 'Day '.$n.' / يوم '.$n;
                }
            @endphp
            <tr>
                <td class="day">{{ ucfirst($wd) }}</td>
                <td>{{ $label }}</td>
            </tr>
        @endforeach
    </table>
    <div class="footer-note">
        التزم بالجدول قدر الإمكان، وفي حال التعديل اختر يوماً بديلاً بنفس التركيز العضلي.
    </div>
</div>

@foreach($days->values() as $di => $day)
    @if($day->is_rest)
        @continue
    @endif
    @php
        $dayNo = $day->sequence_day ?: ($di + 1);
        $sections = $day->sections;
        if ($sections->isEmpty()) {
            $sections = collect([(object)[
                'title' => null,
                'sets' => null,
                'reps_min' => null,
                'reps_max' => null,
                'rest' => null,
                'exercises' => $day->workoutDayExercise,
            ]]);
        }
    @endphp

    {{-- Day separator --}}
    <div class="page day-cover">
        <h1>يوم {{ $dayNo }}</h1>
    </div>

    {{-- Exercises --}}
    <div class="page content">
        @foreach($sections as $section)
            @foreach(($section->exercises ?? collect())->sortBy('sequence')->values() as $ei => $item)
                @php
                    $gallery = $item->videoGallery;
                    $exercise = $item->exercise;
                    $title = optional($gallery)->name ?: optional($exercise)->title ?: ('Exercise '.($ei+1));
                    $img1 = $pdfImg($gallery, 'gallery_thumbnail') ?: $pdfImg($exercise, 'exercise_image');
                    $img2 = $pdfImg($exercise, 'exercise_image');
                    if (!$img2 || $img2 === $img1) {
                        $img2 = $img1;
                    }
                    // Stable app link → redirects to the same video shown in the app
                    $linkId = $gallery->id ?? $exercise->id ?? $item->id;
                    $deepLink = url('/app/exercise/'.$linkId.'/video'.($gallery ? '?gallery=1' : ''));
                    $setRows = is_array($item->sets) ? $item->sets : null;
                    $sets = $section->sets ?? null;
                    if ($sets === null || $sets === '') {
                        $sets = $setRows ? count($setRows) : '—';
                    }
                    $reps = null;
                    if (!empty($section->reps_min) || !empty($section->reps_max)) {
                        $reps = trim(($section->reps_min ?? '').' - '.($section->reps_max ?? ''), ' -');
                    } elseif ($setRows) {
                        $repVals = collect($setRows)->pluck('reps')->filter(fn ($v) => $v !== null && $v !== '')->values();
                        if ($repVals->count() === 1) {
                            $reps = (string) $repVals->first();
                        } elseif ($repVals->count() > 1) {
                            $reps = $repVals->first().' - '.$repVals->last();
                        }
                    }
                    $reps = $reps ?: ($item->duration ?: '—');
                    $rest = $section->rest ?? null;
                    if (($rest === null || $rest === '') && $setRows) {
                        $rest = $setRows[0]['rest'] ?? null;
                    }
                    $rest = $rest ?: '—';
                @endphp
                <div class="ex-block">
                    <div class="ex-title">
                        {{ $ei + 1 }}. {{ $title }}
                        <a class="play" href="{{ $deepLink }}">▶</a>
                    </div>
                    <table class="ex-imgs">
                        <tr>
                            <td>
                                @if($img1)
                                    <a href="{{ $deepLink }}"><img src="{{ $img1 }}" alt="{{ $title }}"></a>
                                @endif
                            </td>
                            <td>
                                @if($img2)
                                    <a href="{{ $deepLink }}"><img src="{{ $img2 }}" alt="{{ $title }}"></a>
                                @endif
                            </td>
                        </tr>
                    </table>
                    <table class="metrics">
                        <tr>
                            <td>
                                <div class="label">Sets</div>
                                <div class="value">{{ $sets }}</div>
                            </td>
                            <td>
                                <div class="label">Reps</div>
                                <div class="value">{{ $reps }}</div>
                            </td>
                            <td>
                                <div class="label">Rest</div>
                                <div class="value">{{ $rest }}</div>
                            </td>
                        </tr>
                    </table>
                    <div class="hr"></div>
                </div>
            @endforeach
        @endforeach
    </div>
@endforeach

</body>
</html>
