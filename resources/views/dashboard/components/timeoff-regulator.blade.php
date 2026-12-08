@php
    $centerX = 140;
    $centerY = 141;
    $radius = 80;
    $needleLength = 67;
    $value = $value ?? null;
    $isAvailable = is_numeric($value) && is_finite((float) $value) && $value >= 0;
    $status = null;
    $statusClass = null;
    $statusDescription = null;
    $needleRotation = null;
    $gradientPrefix = 'timeoff-' . $key;
    $needlePath = sprintf(
        'M %.2f %.2f L %.2f %.2f L %.2f %.2f L %.2f %.2f L %.2f %.2f L %.2f %.2f Z',
        $centerX,
        $centerY - $needleLength,
        $centerX - 2,
        $centerY - 13,
        $centerX - 6,
        $centerY + 5,
        $centerX,
        $centerY,
        $centerX + 6,
        $centerY + 5,
        $centerX + 2,
        $centerY - 13
    );

    $pointAt = function ($fraction, $pointRadius) use ($centerX, $centerY) {
        $angle = M_PI * (1 - $fraction);

        return [
            $centerX + $pointRadius * cos($angle),
            $centerY - $pointRadius * sin($angle),
        ];
    };

    $arcPath = function ($start, $end, $pathRadius) use ($pointAt) {
        $startPoint = $pointAt($start, $pathRadius);
        $endPoint = $pointAt($end, $pathRadius);

        return sprintf(
            'M %.2f %.2f A %.2f %.2f 0 0 1 %.2f %.2f',
            $startPoint[0],
            $startPoint[1],
            $pathRadius,
            $pathRadius,
            $endPoint[0],
            $endPoint[1]
        );
    };

    $lowEnd = $lowMax / $scaleMax;
    $mediumEnd = $mediumMax / $scaleMax;
    $zeroPoint = $pointAt(0, $radius);

    if ($isAvailable) {
        if ($value <= $lowMax) {
            $status = 'LOW';
            $statusClass = 'low';
        } elseif ($value <= $mediumMax) {
            $status = 'MEDIUM';
            $statusClass = 'medium';
        } else {
            $status = 'HIGH';
            $statusClass = 'high';
        }

        foreach ($guidance as $guidanceItem) {
            if ($guidanceItem['status'] === $statusClass) {
                $statusDescription = $guidanceItem['description'];
                break;
            }
        }

        $needleFraction = min((float) $value / $scaleMax, 1);
        $needleRotation = ($needleFraction * 180) - 90;
    }
@endphp

<article class="timeoff-regulator">
    <h3 class="timeoff-regulator__title">{{ $name }}</h3>

    <svg
        class="timeoff-regulator__gauge"
        viewBox="0 0 280 175"
        role="img"
        aria-label="{{ $isAvailable ? $name . ': ' . $formatDays($value) . ' hari, status ' . $status : $name . ': ' . ($isInvalid ? 'data tidak valid' : 'data belum tersedia') }}"
    >
        <defs>
            <linearGradient id="{{ $gradientPrefix }}-low" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="var(--green)" stop-opacity=".76" />
                <stop offset="100%" stop-color="var(--green)" />
            </linearGradient>
            <linearGradient id="{{ $gradientPrefix }}-medium" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="var(--warning)" stop-opacity=".78" />
                <stop offset="100%" stop-color="var(--warning)" />
            </linearGradient>
            <linearGradient id="{{ $gradientPrefix }}-high" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="var(--danger)" stop-opacity=".8" />
                <stop offset="100%" stop-color="var(--danger)" />
            </linearGradient>
        </defs>

        <path
            d="{{ $arcPath(0, 1, $radius) }}"
            class="timeoff-regulator__track-shadow"
            fill="none"
        />
        <path
            d="{{ $arcPath(0, 1, $radius) }}"
            class="timeoff-regulator__track"
            fill="none"
        />
        @if ($lowMax > 0)
            <path
                d="{{ $arcPath(0, $lowEnd, $radius) }}"
                class="timeoff-regulator__segment"
                stroke="url(#{{ $gradientPrefix }}-low)"
                fill="none"
            />
        @endif
        <path
            d="{{ $arcPath($lowEnd, $mediumEnd, $radius) }}"
            class="timeoff-regulator__segment"
            stroke="url(#{{ $gradientPrefix }}-medium)"
            fill="none"
        />
        <path
            d="{{ $arcPath($mediumEnd, 1, $radius) }}"
            class="timeoff-regulator__segment"
            stroke="url(#{{ $gradientPrefix }}-high)"
            fill="none"
        />
        @if ($lowMax === 0)
            <circle
                cx="{{ number_format($zeroPoint[0], 2, '.', '') }}"
                cy="{{ number_format($zeroPoint[1], 2, '.', '') }}"
                r="3.5"
                class="timeoff-regulator__zero-marker"
            />
        @endif
        <path
            d="{{ $arcPath(0.08, 0.92, $radius - 7) }}"
            class="timeoff-regulator__arc-highlight"
            fill="none"
        />
        <path
            d="{{ $arcPath(0.04, 0.96, $radius + 16) }}"
            class="timeoff-regulator__accent-arc"
            fill="none"
        />

        @for ($tickValue = 0; $tickValue <= $scaleMax; $tickValue += $minorTickInterval)
            @php
                $isMajorTick = $tickValue % $majorTickInterval === 0
                    || $tickValue === $lowMax
                    || $tickValue === $mediumMax;
                $tickFraction = $tickValue / $scaleMax;
                $tickStart = $pointAt($tickFraction, $radius + ($isMajorTick ? 5 : 8));
                $tickEnd = $pointAt($tickFraction, $radius + ($isMajorTick ? 16 : 12));
            @endphp
            <line
                x1="{{ number_format($tickStart[0], 2, '.', '') }}"
                y1="{{ number_format($tickStart[1], 2, '.', '') }}"
                x2="{{ number_format($tickEnd[0], 2, '.', '') }}"
                y2="{{ number_format($tickEnd[1], 2, '.', '') }}"
                class="timeoff-regulator__tick{{ $isMajorTick ? ' timeoff-regulator__tick--major' : '' }}"
            />
        @endfor

        @for ($scaleValue = 0; $scaleValue <= $scaleMax; $scaleValue += $majorTickInterval)
            @php
                $labelPoint = $pointAt($scaleValue / $scaleMax, $radius + 36);
            @endphp
            <text
                x="{{ number_format($labelPoint[0], 2, '.', '') }}"
                y="{{ number_format($labelPoint[1] + 4, 2, '.', '') }}"
                class="timeoff-regulator__scale-value"
            >{{ $formatDays($scaleValue) }}</text>
        @endfor

        @if ($isAvailable)
            <g
                class="timeoff-regulator__needle-group"
                style="transform: rotate({{ number_format($needleRotation, 2, '.', '') }}deg)"
            >
                <path d="{{ $needlePath }}" class="timeoff-regulator__needle" />
                <path
                    d="M {{ $centerX }} {{ $centerY - $needleLength + 12 }} L {{ $centerX }} {{ $centerY - 22 }}"
                    class="timeoff-regulator__needle-highlight"
                />
            </g>
            <circle cx="{{ $centerX }}" cy="{{ $centerY }}" r="11" class="timeoff-regulator__pivot-shadow" />
            <circle cx="{{ $centerX }}" cy="{{ $centerY }}" r="8" class="timeoff-regulator__pivot-ring" />
            <circle cx="{{ $centerX }}" cy="{{ $centerY }}" r="5" class="timeoff-regulator__pivot" />
        @endif
    </svg>

    <div class="timeoff-regulator__value-display">
        @if ($isAvailable)
            <strong class="timeoff-regulator__value">{{ $formatDays($value) }}</strong>
            <span class="timeoff-regulator__unit">hari digunakan</span>
        @else
            <strong class="timeoff-regulator__value">—</strong>
            <span class="timeoff-regulator__unit">{{ $isInvalid ? 'data tidak valid' : 'data belum tersedia' }}</span>
        @endif
    </div>

    <div class="timeoff-regulator__status-panel{{ $isAvailable ? ' timeoff-regulator__status-panel--' . $statusClass : ' timeoff-regulator__status-panel--invalid' }}">
        @if ($isAvailable)
            <span class="timeoff-regulator__status timeoff-regulator__status--{{ $statusClass }}">
                {{ $status }}
            </span>
            <p class="timeoff-regulator__description">{{ $statusDescription }}</p>
        @elseif ($isInvalid)
            <span class="timeoff-regulator__status timeoff-regulator__status--invalid">Data tidak valid</span>
        @else
            <span class="timeoff-regulator__status timeoff-regulator__status--invalid">Data belum tersedia</span>
        @endif
    </div>

    <div class="timeoff-regulator__reference" aria-label="Panduan kategori penggunaan">
        @foreach ($guidance as $guidanceItem)
            <div class="timeoff-regulator__reference-item{{ $isAvailable && $guidanceItem['status'] === $statusClass ? ' timeoff-regulator__reference-item--current timeoff-regulator__reference-item--' . $guidanceItem['status'] : '' }}">
                <span class="timeoff-regulator__reference-status">
                    {{ strtoupper($guidanceItem['status']) }}
                </span>
                <span class="timeoff-regulator__reference-range">{{ $guidanceItem['range'] }}</span>
            </div>
        @endforeach
    </div>
</article>
