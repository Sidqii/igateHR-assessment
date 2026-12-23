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
            'detailLabel' => 'Detail Cuti',
            'detailUrl' => '/cuti',
            'guidance' => [
                [
                    'status' => 'low',
                    'summary' => 'Penggunaan cuti masih relatif sedikit.',
                    'range' => '0 - 6 hari',
                    'description' => 'Jatah cutimu masih banyak, nih! Yuk, sesekali jadwalkan waktu istirahat biar energi tetap fresh dan nggak gampang burnout.',
                ],
                [
                    'status' => 'medium',
                    'summary' => 'Penggunaan cuti sudah sesuai rentang acuan.',
                    'range' => '7 - 12 hari',
                    'description' => 'Mantap, penggunaan cutimu sudah seimbang dan terencana! Sisa kuota tahun ini bisa tetap kamu atur sesuai jadwal kerja.',
                ],
                [
                    'status' => 'high',
                    'summary' => 'Penggunaan cuti cukup banyak pada tahun ini.',
                    'range' => 'Lebih dari 12 hari',
                    'description' => 'Kamu sudah memanfaatkan tambahan cuti (carry over/masa kerja) dengan optimal! Tetap pastikan koordinasi dan handover tugas berjalan lancar sebelum cuti, ya.',
                ],
            ],
        ],
        [
            'key' => 'sakit',
            'name' => 'Sakit',
            'lowMax' => 3,
            'lowInclusive' => false,
            'mediumMax' => 6,
            'scaleMax' => 7,
            'majorTickInterval' => 1,
            'minorTickInterval' => 1,
            'detailLabel' => 'Detail Sakit',
            'detailUrl' => '/sakit',
            'guidance' => [
                [
                    'status' => 'low',
                    'summary' => 'Apotek tutup soalnya kamu gada obat😎',
                    'range' => '0 - 3 hari',
                    'description' => 'Keren, kondisi kesehatan dan kehadiranmu prima banget! Tetap jaga pola hidup sehat dan ritme kerjamu, ya.',
                ],
                [
                    'status' => 'medium',
                    'summary' => 'Luas samudra kamu sebrangi😮',
                    'range' => '4 - 6 hari',
                    'description' => 'Masih dalam batas wajar, kok. Pastikan surat dokternya sudah di-upload dan jangan lupa jaga kesehatan!',
                ],
                [
                    'status' => 'high',
                    'summary' => 'Lihatlah luka ini... Lubang di hatiku ini tidak bisa diisi oleh apa pun.',
                    'range' => 'Lebih dari 6 hari',
                    'description' => 'Izin sakitmu sudah lewat batas wajar (3%). Tim HR atau Atasan mungkin akan mengajak ngobrol soal kondisi kesehatan dan beban kerjamu.',
                ],
            ],
        ],
        [
            'key' => 'unpaid',
            'name' => 'Unpaid Leave',
            'lowMax' => 0,
            'mediumMax' => 5,
            'scaleMax' => 6,
            'majorTickInterval' => 1,
            'minorTickInterval' => 1,
            'detailLabel' => 'Detail Unpaid Leave',
            'detailUrl' => '/unpaid-leave',
            'guidance' => [
                [
                    'status' => 'low',
                    'summary' => 'Tidak ada cuti tidak berbayar yang digunakan.',
                    'range' => '0 hari',
                    'description' => 'Sip, 0 unpaid leave! Perencanaan cutimu rapi sehingga penghasilan bulananmu tetap aman 100%.',
                ],
                [
                    'status' => 'medium',
                    'summary' => 'Penggunaan masih dalam batas toleransi.',
                    'range' => '5 hari',
                    'description' => 'Masih dalam batas toleransi untuk kondisi darurat. Ke depannya, usahakan pakai jatah cuti tahunan dulu kalau masih ada, ya.',
                ],
                [
                    'status' => 'high',
                    'summary' => 'Penggunaan perlu mendapatkan perhatian lebih lanjut.',
                    'range' => 'Lebih dari 5 hari',
                    'description' => 'Sudah melewati batas toleransi, nih. Prioritaskan sisa cuti tahunan dulu supaya jadwal tim tetap aman dan gaji nggak terpotong.',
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
