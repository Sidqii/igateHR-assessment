@php
    $centerX = 180;
    $centerY = 204;
    $radius = 128;
    $needleLength = 112;
    $arcStartAngle = 200;
    $arcSweepAngle = 220;
    $dialRadius = $radius - 20;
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
        $centerX - 2.5,
        $centerY - 15,
        $centerX - 7,
        $centerY + 8,
        $centerX,
        $centerY + 3,
        $centerX + 7,
        $centerY + 8,
        $centerX + 2.5,
        $centerY - 15
    );

    $pointAt = function ($fraction, $pointRadius) use ($centerX, $centerY, $arcStartAngle, $arcSweepAngle) {
        $angle = deg2rad($arcStartAngle - ($fraction * $arcSweepAngle));

        return [
            $centerX + $pointRadius * cos($angle),
            $centerY - $pointRadius * sin($angle),
        ];
    };

    $arcPath = function ($start, $end, $pathRadius) use ($pointAt, $arcSweepAngle) {
        $startPoint = $pointAt($start, $pathRadius);
        $endPoint = $pointAt($end, $pathRadius);
        $largeArc = ($end - $start) * $arcSweepAngle > 180 ? 1 : 0;

        return sprintf(
            'M %.2f %.2f A %.2f %.2f 0 %d 1 %.2f %.2f',
            $startPoint[0],
            $startPoint[1],
            $pathRadius,
            $pathRadius,
            $largeArc,
            $endPoint[0],
            $endPoint[1]
        );
    };

    $lowEnd = $lowMax / $scaleMax;
    $mediumEnd = $mediumMax / $scaleMax;
    $zeroPoint = $pointAt(0, $radius);
    $dialSurfacePath = $arcPath(0, 1, $dialRadius)
        . sprintf(' L %.2f %.2f Z', $centerX, $centerY);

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
        $needleRotation = ($needleFraction * $arcSweepAngle) - ($arcSweepAngle / 2);
    }
@endphp

<article class="timeoff-regulator timeoff-regulator--{{ $key }}">
    <header class="timeoff-regulator__header">
        <h3 class="timeoff-regulator__title">{{ $name }}</h3>
        <span class="timeoff-regulator__scale">Skala 0–{{ $formatDays($scaleMax) }} hari</span>
    </header>

    <div class="timeoff-regulator__dial">
        <svg
            class="timeoff-regulator__gauge"
            viewBox="0 0 360 290"
            role="img"
            aria-label="{{ $isAvailable ? $name . ': ' . $formatDays($value) . ' hari, status ' . $status : $name . ': ' . ($isInvalid ? 'data tidak valid' : 'data belum tersedia') }}"
        >
            <defs>
                <radialGradient id="{{ $gradientPrefix }}-dial" cx="50%" cy="46%" r="68%">
                    <stop offset="0%" stop-color="var(--surface)" />
                    <stop offset="100%" stop-color="var(--surface-muted)" />
                </radialGradient>
                <linearGradient id="{{ $gradientPrefix }}-low" x1="0%" y1="100%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="var(--gauge-low-start)" />
                    <stop offset="100%" stop-color="var(--gauge-low-end)" />
                </linearGradient>
                <linearGradient id="{{ $gradientPrefix }}-medium" x1="0%" y1="100%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="var(--gauge-medium-start)" />
                    <stop offset="100%" stop-color="var(--gauge-medium-end)" />
                </linearGradient>
                <linearGradient id="{{ $gradientPrefix }}-high" x1="0%" y1="100%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="var(--gauge-high-start)" />
                    <stop offset="100%" stop-color="var(--gauge-high-end)" />
                </linearGradient>
                <linearGradient id="{{ $gradientPrefix }}-needle" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="var(--ink-soft)" />
                    <stop offset="48%" stop-color="var(--surface)" />
                    <stop offset="100%" stop-color="var(--ink-soft)" />
                </linearGradient>
            </defs>

            <path
                d="{{ $dialSurfacePath }}"
                class="timeoff-regulator__dial-face"
                fill="url(#{{ $gradientPrefix }}-dial)"
            />
            <path
                d="{{ $arcPath(0, 1, $radius) }}"
                class="timeoff-regulator__bezel"
                fill="none"
            />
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
                    r="5"
                    class="timeoff-regulator__zero-marker"
                />
            @endif
            <path
                d="{{ $arcPath(0.08, 0.92, $dialRadius - 2) }}"
                class="timeoff-regulator__inner-highlight"
                fill="none"
            />

            @for ($tickValue = 0; $tickValue <= $scaleMax; $tickValue += $minorTickInterval)
                @php
                    $isMajorTick = $tickValue % $majorTickInterval === 0
                        || $tickValue === $lowMax
                        || $tickValue === $mediumMax;
                    $tickFraction = $tickValue / $scaleMax;
                    $tickStart = $pointAt($tickFraction, $radius + ($isMajorTick ? 3 : 7));
                    $tickEnd = $pointAt($tickFraction, $radius + ($isMajorTick ? 17 : 12));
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
                    $labelPoint = $pointAt($scaleValue / $scaleMax, $radius + 33);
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
                    <path
                        d="{{ $needlePath }}"
                        class="timeoff-regulator__needle"
                        fill="url(#{{ $gradientPrefix }}-needle)"
                    />
                    <path
                        d="M {{ $centerX }} {{ $centerY - $needleLength + 10 }} L {{ $centerX }} {{ $centerY - 20 }}"
                        class="timeoff-regulator__needle-highlight"
                    />
                </g>
            @endif
            <circle cx="{{ $centerX }}" cy="{{ $centerY }}" r="11" class="timeoff-regulator__pivot-shadow" />
            <circle cx="{{ $centerX }}" cy="{{ $centerY }}" r="8" class="timeoff-regulator__pivot-ring" />
            <circle cx="{{ $centerX }}" cy="{{ $centerY }}" r="5" class="timeoff-regulator__pivot" />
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
