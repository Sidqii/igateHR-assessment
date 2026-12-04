@include('component.apex-chart', [
    'chartId' => 'dashboard-attendance',
    'type' => 'bar',
    'categories' => $chartKehadiran['bulan'] ?? [],
    'series' => [
        ['name' => 'Hari kerja', 'data' => $chartKehadiran['hari_kerja'] ?? []],
        ['name' => 'Kehadiran', 'data' => $chartKehadiran['kehadiran'] ?? []],
    ],
    'description' => 'Grafik bulanan hari kerja dan kehadiran',
])
