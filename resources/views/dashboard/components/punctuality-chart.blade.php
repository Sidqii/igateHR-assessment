@include('component.apex-chart', [
    'chartId' => 'dashboard-punctuality',
    'type' => 'bar',
    'categories' => ['Tepat waktu', 'Telat ≤ 15 menit', 'Telat > 15 menit'],
    'series' => [[
        'name' => 'Jumlah clock-in',
        'data' => [
            $telat['onTime'] ?? null,
            $telat['telat_≤15_menit'] ?? null,
            $telat['telat_>15_menit'] ?? null,
        ],
    ]],
    'height' => 140,
    'description' => 'Jumlah clock-in tepat waktu dan terlambat',
])
