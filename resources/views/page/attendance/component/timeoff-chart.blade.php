@include('component.apex-chart', [
    'chartId' => 'attendance-report-timeoff',
    'type' => 'donut',
    'categories' => $chartColumnTimeoff['bulan'] ?? [],
    'series' => [
        ['name' => 'Cuti', 'data' => $chartColumnTimeoff['cuti'] ?? []],
        ['name' => 'Sakit', 'data' => $chartColumnTimeoff['sakit'] ?? []],
        ['name' => 'Unpaid', 'data' => $chartColumnTimeoff['unpaid'] ?? []],
    ],
    'description' => 'Grafik bulanan cuti, sakit, dan unpaid leave yang disetujui',
])
