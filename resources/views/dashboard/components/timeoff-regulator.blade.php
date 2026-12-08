@php
    $centerX = 110;
    $centerY = 104;
    $radius = 76;
    $needleLength = 54;
    $value = $value ?? null;
    $isAvailable = is_numeric($value) && is_finite((float) $value) && $value >= 0;
    $status = null;
    $statusClass = null;
    $statusDescription = null;
    $needleX = null;
    $needleY = null;

    $pointAt = function ($fraction) use ($centerX, $centerY, $radius) {
        $angle = M_PI * (1 - $fraction);

        return [
            $centerX + $radius * cos($angle),
            $centerY - $radius * sin($angle),
        ];
    };

    $arcPath = function ($start, $end) use ($pointAt, $radius) {
        $startPoint = $pointAt($start);
        $endPoint = $pointAt($end);

        return sprintf(
            'M %.2f %.2f A %.2f %.2f 0 0 1 %.2f %.2f',
            $startPoint[0],
            $startPoint[1],
            $radius,
            $radius,
            $endPoint[0],
            $endPoint[1]
        );
    };

    $lowEnd = $lowMax === 0 ? 0.003 : $lowMax / $scaleMax;
    $mediumEnd = $mediumMax / $scaleMax;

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
                $statusDescription = $guidanceItem['summary'];
                break;
            }
        }

        $needleFraction = min((float) $value / $scaleMax, 1);
        $needleAngle = M_PI * (1 - $needleFraction);
        $needleX = $centerX + $needleLength * cos($needleAngle);
        $needleY = $centerY - $needleLength * sin($needleAngle);
    }
@endphp

<article class="timeoff-regulator">
    <h3 class="timeoff-regulator__title">{{ $name }}</h3>

    <svg
        class="timeoff-regulator__gauge"
        viewBox="0 0 220 132"
        role="img"
        aria-label="{{ $isAvailable ? $name . ': ' . number_format((float) $value, 2, ',', '.') . ' hari, status ' . $status : $name . ': ' . ($isInvalid ? 'data tidak valid' : 'data belum tersedia') }}"
    >
        <path
            d="{{ $arcPath(0, 1) }}"
            class="timeoff-regulator__track"
            fill="none"
        />
        <path
            d="{{ $arcPath(0, $lowEnd) }}"
            class="timeoff-regulator__segment timeoff-regulator__segment--low"
            fill="none"
        />
        <path
            d="{{ $arcPath($lowEnd, $mediumEnd) }}"
            class="timeoff-regulator__segment timeoff-regulator__segment--medium"
            fill="none"
        />
        <path
            d="{{ $arcPath($mediumEnd, 1) }}"
            class="timeoff-regulator__segment timeoff-regulator__segment--high"
            fill="none"
        />

        @if ($isAvailable)
            <line
                x1="{{ $centerX }}"
                y1="{{ $centerY }}"
                x2="{{ number_format($needleX, 2, '.', '') }}"
                y2="{{ number_format($needleY, 2, '.', '') }}"
                class="timeoff-regulator__needle"
            />
            <circle cx="{{ $centerX }}" cy="{{ $centerY }}" r="6" class="timeoff-regulator__pivot" />
            <text x="{{ $centerX }}" y="82" class="timeoff-regulator__value">
                {{ number_format((float) $value, 2, ',', '.') }}
            </text>
            <text x="{{ $centerX }}" y="96" class="timeoff-regulator__unit">hari</text>
        @else
            <text x="{{ $centerX }}" y="84" class="timeoff-regulator__value">—</text>
            <text x="{{ $centerX }}" y="98" class="timeoff-regulator__unit">data tidak tersedia</text>
        @endif
    </svg>

    <div class="timeoff-regulator__scale" aria-hidden="true">
        <span class="timeoff-regulator__scale-label timeoff-regulator__scale-label--low">LOW</span>
        <span class="timeoff-regulator__scale-label timeoff-regulator__scale-label--medium">MEDIUM</span>
        <span class="timeoff-regulator__scale-label timeoff-regulator__scale-label--high">HIGH</span>
    </div>

    <div class="timeoff-regulator__details">
        @if ($isAvailable)
            <p class="timeoff-regulator__status timeoff-regulator__status--{{ $statusClass }}">
                {{ $status }}
            </p>
        @elseif ($isInvalid)
            <p class="timeoff-regulator__status timeoff-regulator__status--invalid">Data tidak valid</p>
        @else
            <p class="timeoff-regulator__status timeoff-regulator__status--invalid">Data belum tersedia</p>
        @endif

        @if ($isAvailable)
            <p class="timeoff-regulator__description">{{ $statusDescription }}</p>
        @endif

        <ul class="timeoff-regulator__guidance" aria-label="Panduan kategori penggunaan">
            @foreach ($guidance as $guidanceItem)
                <li class="timeoff-regulator__guidance-item{{ $isAvailable && $guidanceItem['status'] === $statusClass ? ' timeoff-regulator__guidance-item--current' : '' }}">
                    <div class="timeoff-regulator__guidance-heading">
                        <span class="timeoff-regulator__guidance-status timeoff-regulator__guidance-status--{{ $guidanceItem['status'] }}">
                            {{ strtoupper($guidanceItem['status']) }}
                        </span>
                        <span class="timeoff-regulator__guidance-range">{{ $guidanceItem['range'] }}</span>
                    </div>
                    <p class="timeoff-regulator__guidance-description">{{ $guidanceItem['description'] }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</article>
