@php
    $type = $type ?? 'bar';
    $height = $height ?? 250;
    $description = $description ?? '';
@endphp

<div
    class="apex-chart"
    data-apex-chart
    data-chart-id="{{ $chartId }}"
    data-chart-type="{{ $type }}"
    data-chart-height="{{ $height }}"
>
    <div class="apex-chart-canvas" role="img" aria-label="{{ $description }}" data-apex-chart-canvas></div>
    <p class="apex-chart-empty" data-apex-chart-empty hidden>Belum ada data untuk ditampilkan.</p>
    <script type="application/json" data-apex-chart-payload>@json(['categories' => $categories, 'series' => $series])</script>
</div>
