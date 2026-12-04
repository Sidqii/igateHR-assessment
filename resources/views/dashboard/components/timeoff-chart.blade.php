@include('component.apex-chart', [
    'chartId' => 'dashboard-timeoff',
    'type' => 'line',
    'categories' => $chartTimeoff['bulan'] ?? [],
    'series' => [
        ['name' => 'Cuti', 'data' => $chartTimeoff['cuti'] ?? []],
        ['name' => 'Sakit', 'data' => $chartTimeoff['sakit'] ?? []],
        ['name' => 'Unpaid Leave', 'data' => $chartTimeoff['unpaid'] ?? []],
    ],
    'description' => 'Grafik bulanan cuti, sakit, dan unpaid leave yang disetujui',
])
