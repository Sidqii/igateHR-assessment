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
                    'description' => 'Karyawan jarang mengambil hak cutinya. Hal ini sering menjadi catatan HR karena berisiko memicu burnout (kelelahan kerja) atau penumpukan utang cuti perusahaan di akhir tahun.',
                ],
                [
                    'status' => 'medium',
                    'summary' => 'Penggunaan cuti sudah sesuai rentang acuan.',
                    'range' => '7 sampai 12 hari',
                    'description' => ' Penggunaan hak cuti secara sehat dan terencana sesuai kuota yang diberikan perusahaan.',
                ],
                [
                    'status' => 'high',
                    'summary' => 'Penggunaan cuti cukup banyak pada tahun ini.',
                    'range' => 'Lebih dari 12 hari',
                    'description' => 'Hanya terjadi jika perusahaan memiliki kebijakan carry over (akumulasi sisa cuti tahun sebelumnya) atau memberikan jatah cuti ekstra berdasarkan masa kerja.',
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
            'guidance' => [
                [
                    'status' => 'low',
                    'summary' => 'Apotek tutup soalnya kamu gada obat😎',
                    'range' => '0 sampai 3 hari',
                    'description' => 'Tingkat ketidakhadiran di bawah 1,5% dari total hari kerja. Menunjukkan kondisi kesehatan dan produktivitas kerja yang sangat baik',
                ],
                [
                    'status' => 'medium',
                    'summary' => 'Luas samudra kamu sebrangi😮',
                    'range' => '4 sampai 6 hari',
                    'description' => 'Berada di kisaran 1,5% – 3% dari total hari kerja. Angka ini masih dianggap batas toleransi wajar dalam operasional perusahaan',
                ],
                [
                    'status' => 'high',
                    'summary' => 'Lihatlah luka ini... Lubang di hatiku ini tidak bisa diisi oleh apa pun.',
                    'range' => 'Lebih dari 6 hari',
                    'description' => 'Tingkat absensi di atas 3% mulai dianggap tinggi dan memerlukan evaluasi (misalnya mengecek beban kerja berlebih, kondisi lingkungan kerja, atau masalah kesehatan kronis karyawan).',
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
            'guidance' => [
                [
                    'status' => 'low',
                    'summary' => 'Tidak ada cuti tidak berbayar yang digunakan.',
                    'range' => '0 hari',
                    'description' => ' Masih dapat ditoleransi apabila terjadi keadaan darurat yang tidak masuk dalam kategori izin khusus berbayar.',
                ],
                [
                    'status' => 'medium',
                    'summary' => 'Penggunaan masih dalam batas toleransi.',
                    'range' => '5 hari',
                    'description' => ' Masih dapat ditoleransi apabila terjadi keadaan darurat yang tidak masuk dalam kategori izin khusus berbayar.',
                ],
                [
                    'status' => 'high',
                    'summary' => 'Penggunaan perlu mendapatkan perhatian lebih lanjut.',
                    'range' => 'Lebih dari 5 hari',
                    'description' => 'Dianggap tinggi karena menandakan karyawan tidak mampu mengelola jatah cuti tahunannya atau sedang menghadapi kendala pribadi berkepanjangan yang berpotensi mengganggu jadwal tim.',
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
