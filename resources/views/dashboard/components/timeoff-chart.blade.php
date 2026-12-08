@php
    $timeoffCategories = [
        [
            'key' => 'cuti',
            'name' => 'Cuti Tahunan',
            'lowMax' => 6,
            'mediumMax' => 12,
            'scaleMax' => 18,
            'guidance' => [
                [
                    'status' => 'low',
                    'summary' => 'Penggunaan cuti masih relatif sedikit.',
                    'range' => '',
                    'description' => 'Hak cuti yang digunakan masih relatif sedikit.',
                ],
                [
                    'status' => 'medium',
                    'summary' => 'Penggunaan cuti sudah sesuai rentang acuan.',
                    'range' => '',
                    'description' => 'Penggunaan cuti sesuai rentang acuan.',
                ],
                [
                    'status' => 'high',
                    'summary' => 'Penggunaan cuti cukup banyak pada tahun ini.',
                    'range' => '',
                    'description' => 'Perlu memperhatikan ketentuan kuota tambahan atau carry over.',
                ],
            ],
        ],
        [
            'key' => 'sakit',
            'name' => 'Sakit',
            'lowMax' => 3,
            'mediumMax' => 6,
            'scaleMax' => 9,
            'guidance' => [
                [
                    'status' => 'low',
                    'summary' => 'Apotek tutup soalnya kamu gada obat😎',
                    'range' => '',
                    'description' => 'Penggunaan rendah.',
                ],
                [
                    'status' => 'medium',
                    'summary' => 'Luas samudra kamu sebrangi😮',
                    'range' => '',
                    'description' => 'Penggunaan dalam rentang toleransi.',
                ],
                [
                    'status' => 'high',
                    'summary' => 'Lihatlah luka ini... Lubang di hatiku ini tidak bisa diisi oleh apa pun.',
                    'range' => '',
                    'description' => 'Perlu perhatian lebih lanjut.',
                ],
            ],
        ],
        [
            'key' => 'unpaid',
            'name' => 'Unpaid Leave',
            'lowMax' => 0,
            'mediumMax' => 5,
            'scaleMax' => 10,
            'guidance' => [
                [
                    'status' => 'low',
                    'summary' => 'Tidak ada cuti tidak berbayar yang digunakan.',
                    'range' => '',
                    'description' => 'Tidak menggunakan unpaid leave.',
                ],
                [
                    'status' => 'medium',
                    'summary' => 'Penggunaan masih dalam batas toleransi.',
                    'range' => '',
                    'description' => 'Masih dalam batas toleransi.',
                ],
                [
                    'status' => 'high',
                    'summary' => 'Penggunaan perlu mendapatkan perhatian lebih lanjut.',
                    'range' => '',
                    'description' => 'Perlu perhatian lebih lanjut.',
                ],
            ],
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
