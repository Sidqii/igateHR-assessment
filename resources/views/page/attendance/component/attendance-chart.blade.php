@include('component.apex-chart', [
    'chartId' => 'attendance-report-attendance',
    'type' => 'bar',
    'categories' => $chartColumnKehadiran['bulan'] ?? [],
    'series' => [
        ['name' => 'Hari kerja', 'data' => $chartColumnKehadiran['hari_kerja'] ?? []],
        ['name' => 'Hadir', 'data' => $chartColumnKehadiran['kehadiran'] ?? []],
    ],
    'description' => 'Grafik bulanan hari kerja dan kehadiran',
])
