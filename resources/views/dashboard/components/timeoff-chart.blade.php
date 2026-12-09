@php
    $timeoffCategories = [
        [
            'key' => 'cuti',
            'name' => 'Cuti Tahunan',
            'lowMax' => 6,
            'mediumMax' => 12,
            'scaleMax' => 24,
            'majorTickInterval' => 4,
            'minorTickInterval' => 1,
            'guidance' => [
                [
                    'status' => 'low',
                    'summary' => 'Penggunaan cuti masih relatif sedikit.',
                    'range' => '0 sampai 6 hari',
                    'description' => 'Hak cuti yang digunakan masih relatif sedikit.',
                ],
                [
                    'status' => 'medium',
                    'summary' => 'Penggunaan cuti sudah sesuai rentang acuan.',
                    'range' => 'Lebih dari 6 sampai 12 hari',
                    'description' => 'Penggunaan cuti sesuai rentang acuan.',
                ],
                [
                    'status' => 'high',
                    'summary' => 'Penggunaan cuti cukup banyak pada tahun ini.',
                    'range' => 'Lebih dari 12 hari',
                    'description' => 'Perlu memperhatikan ketentuan kuota tambahan atau carry over.',
                ],
            ],
        ],
        [
            'key' => 'sakit',
            'name' => 'Sakit',
            'lowMax' => 3,
            'lowInclusive' => false,
            'mediumMax' => 6,
            'scaleMax' => 6,
            'majorTickInterval' => 1,
            'minorTickInterval' => 1,
            'guidance' => [
                [
                    'status' => 'low',
                    'summary' => 'Apotek tutup soalnya kamu gada obat😎',
                    'range' => '0 sampai sebelum 3 hari',
                    'description' => 'Penggunaan rendah.',
                ],
                [
                    'status' => 'medium',
                    'summary' => 'Luas samudra kamu sebrangi😮',
                    'range' => '3 sampai 6 hari',
                    'description' => 'Penggunaan dalam rentang toleransi.',
                ],
                [
                    'status' => 'high',
                    'summary' => 'Lihatlah luka ini... Lubang di hatiku ini tidak bisa diisi oleh apa pun.',
                    'range' => 'Lebih dari 6 hari',
                    'description' => 'Perlu perhatian lebih lanjut.',
                ],
            ],
        ],
        [
            'key' => 'unpaid',
            'name' => 'Unpaid Leave',
            'lowMax' => 0,
            'mediumMax' => 2,
            'scaleMax' => 5,
            'majorTickInterval' => 1,
            'minorTickInterval' => 1,
            'guidance' => [
                [
                    'status' => 'low',
                    'summary' => 'Tidak ada cuti tidak berbayar yang digunakan.',
                    'range' => '0 hari',
                    'description' => 'Tidak menggunakan unpaid leave.',
                ],
                [
                    'status' => 'medium',
                    'summary' => 'Penggunaan masih dalam batas toleransi.',
                    'range' => 'Lebih dari 0 sampai 5 hari',
                    'description' => 'Masih dalam batas toleransi.',
                ],
                [
                    'status' => 'high',
                    'summary' => 'Penggunaan perlu mendapatkan perhatian lebih lanjut.',
                    'range' => 'Lebih dari 5 hari',
                    'description' => 'Perlu perhatian lebih lanjut.',
                ],
            ],
        ],
    ];

    $formatDays = static function ($value) {
        $displayValue = floor((float) $value * 100) / 100;
        $formattedValue = number_format($displayValue, 2, ',', '.');

        return rtrim(rtrim($formattedValue, '0'), ',');
    };

    $timeoffData = $chartTimeoff ?? null;

    foreach ($timeoffCategories as &$category) {
        $category['formatDays'] = $formatDays;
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
