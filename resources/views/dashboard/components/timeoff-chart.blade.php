@php
    $timeoffValues = [
        'Cuti' => array_sum($chartTimeoff['cuti'] ?? []),
        'Sakit' => array_sum($chartTimeoff['sakit'] ?? []),
        'Unpaid Leave' => array_sum($chartTimeoff['unpaid'] ?? []),
    ];
    $timeoffTotal = array_sum($timeoffValues);
    $timeoffSeries = [];

    foreach ($timeoffValues as $category => $days) {
        $timeoffSeries[] = ['name' => $category, 'data' => [$days]];
    }
@endphp

@if ($timeoffTotal > 0)
    <div class="dashboard-timeoff-layout">
        @include('component.apex-chart', [
            'chartId' => 'dashboard-timeoff',
            'type' => 'donut',
            'categories' => ['Total'],
            'series' => $timeoffSeries,
            'description' => 'Distribusi total hari cuti, sakit, dan unpaid leave yang disetujui',
        ])

        <aside class="dashboard-timeoff-summary" aria-label="Rincian penggunaan cuti">
            <h3 class="dashboard-timeoff-summary__heading">Rincian kategori</h3>

            <ul class="dashboard-timeoff-legend">
                @foreach ($timeoffValues as $category => $days)
                    <li class="dashboard-timeoff-legend__item">
                        <span
                            class="dashboard-timeoff-legend__swatch dashboard-timeoff-legend__swatch--{{ $loop->index }}"
                            aria-hidden="true"
                        ></span>

                        <span class="dashboard-timeoff-legend__category">
                            <span>{{ $category }}</span>
                            <strong>{{ number_format($days, 2, ',', '.') }} hari</strong>
                        </span>

                        <span class="dashboard-timeoff-legend__percentage">
                            {{ number_format(($days / $timeoffTotal) * 100, 1, ',', '.') }}%
                        </span>
                    </li>
                @endforeach
            </ul>
        </aside>
    </div>
@else
    <p class="apex-chart-empty dashboard-timeoff-empty">
        Tidak ada penggunaan cuti, sakit, atau unpaid leave pada periode ini.
    </p>
@endif
