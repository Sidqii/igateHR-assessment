@php
    $timeoffCategories = [
        [
            'key' => 'cuti',
            'name' => 'Cuti Tahunan',
            'lowMax' => 6,
            'mediumMax' => 12,
            'scaleMax' => 18,
            'rangeLabel' => 'LOW ≤6 · MEDIUM >6–12 · HIGH >12 hari/tahun',
        ],
        [
            'key' => 'sakit',
            'name' => 'Sakit',
            'lowMax' => 3,
            'mediumMax' => 6,
            'scaleMax' => 9,
            'rangeLabel' => 'LOW ≤3 · MEDIUM >3–6 · HIGH >6 hari/tahun',
        ],
        [
            'key' => 'unpaid',
            'name' => 'Unpaid Leave',
            'lowMax' => 0,
            'mediumMax' => 5,
            'scaleMax' => 10,
            'rangeLabel' => 'LOW = 0 · MEDIUM >0–5 · HIGH >5 hari/tahun',
        ],
    ];

    $timeoffData = $chartTimeoff ?? null;

    foreach ($timeoffCategories as &$category) {
        $monthlyValues = is_array($timeoffData) && array_key_exists($category['key'], $timeoffData)
            ? $timeoffData[$category['key']]
            : null;
        $isValid = is_array($monthlyValues) && count($monthlyValues) > 0;
        $category['isInvalid'] = false;

        if ($isValid) {
            foreach ($monthlyValues as $monthlyValue) {
                if (!is_numeric($monthlyValue) || !is_finite((float) $monthlyValue) || $monthlyValue < 0) {
                    $isValid = false;
                    $category['isInvalid'] = true;
                    break;
                }
            }
        }

        if ($isValid) {
            $category['value'] = array_sum($monthlyValues);
            $isValid = is_finite((float) $category['value']);

            if (!$isValid) {
                $category['isInvalid'] = true;
                $category['value'] = null;
            }
        } else {
            $category['value'] = null;
        }
    }

    unset($category);
@endphp

<div class="dashboard-regulators" aria-label="Penggunaan leave tahun berjalan">
    @foreach ($timeoffCategories as $category)
        @include('dashboard.components.timeoff-regulator', $category)
    @endforeach
</div>
