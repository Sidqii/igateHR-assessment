function formatDays(value) {
    const number = Number(value);
    if (!Number.isFinite(number)) return '—';
    return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(number) + ' hari';
}

function monthlyColumnOptions(payload, common) {
    return {
        ...common,
        colors: [common.colors[0], common.colors[1]],
        chart: { ...common.chart, type: 'bar' },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: payload.series.length > 2 ? '52%' : '42%',
                borderRadius: 3,
                borderRadiusApplication: 'end',
            },
        },
        stroke: { show: true, width: 2, colors: ['transparent'] },
        xaxis: {
            categories: payload.categories,
            labels: {
                rotate: -35,
                rotateAlways: false,
                trim: true,
                hideOverlappingLabels: true,
                style: { colors: common.chart.foreColor, fontSize: '10px' },
            },
            axisBorder: { color: common.grid.borderColor },
            axisTicks: { color: common.grid.borderColor },
        },
        yaxis: {
            min: 0,
            forceNiceScale: true,
            labels: { style: { colors: common.chart.foreColor, fontSize: '10px' } },
        },
        fill: { opacity: 1 },
    };
}

function monthlyTimeoffTrendOptions(payload, common) {
    const hasMultipleMonths = payload.categories.length > 1;

    return {
        ...common,
        colors: [common.colors[1], common.colors[2], common.colors[3]],
        chart: { ...common.chart, type: hasMultipleMonths ? 'line' : 'bar' },
        stroke: { curve: 'smooth', width: hasMultipleMonths ? 2 : 0 },
        markers: { size: hasMultipleMonths ? 4 : 0, hover: { size: 6 } },
        plotOptions: {
            bar: { horizontal: false, columnWidth: '52%', borderRadius: 3 },
        },
        xaxis: {
            categories: payload.categories,
            labels: {
                rotate: -35,
                hideOverlappingLabels: true,
                style: { colors: common.chart.foreColor, fontSize: '10px' },
            },
            axisBorder: { color: common.grid.borderColor },
            axisTicks: { color: common.grid.borderColor },
        },
        yaxis: {
            min: 0,
            forceNiceScale: true,
            labels: {
                formatter: formatDays,
                style: { colors: common.chart.foreColor, fontSize: '10px' },
            },
        },
        tooltip: {
            ...common.tooltip,
            y: { formatter: formatDays },
        },
    };
}

function timeoffDistributionOptions(payload, common, showLegend = true) {
    const categories = payload.series.map((item) => item.name);
    const values = payload.series.map((item) => item.data.reduce((total, value) => {
        if (!Number.isFinite(value) || value < 0) return Number.NaN;
        return total + value;
    }, 0));

    if (values.some((value) => !Number.isFinite(value))) {
        return { emptyMessage: 'Data cuti tidak lengkap atau tidak valid.' };
    }

    const total = values.reduce((sum, value) => sum + value, 0);
    if (total <= 0) {
        return { emptyMessage: 'Tidak ada penggunaan cuti, sakit, atau unpaid leave pada periode ini.' };
    }

    return {
        ...common,
        chart: { ...common.chart, type: 'donut' },
        colors: [common.colors[1], common.colors[2], common.colors[3]],
        labels: categories,
        series: values,
        legend: {
            ...common.legend,
            show: showLegend,
            position: 'bottom',
            horizontalAlign: 'center',
        },
        dataLabels: { enabled: false },
        plotOptions: {
            pie: {
                expandOnClick: false,
                donut: {
                    size: '68%',
                    labels: {
                        show: true,
                        name: { show: true, color: common.chart.foreColor, fontSize: '11px' },
                        value: {
                            show: true,
                            color: common.chart.foreColor,
                            formatter: formatDays,
                        },
                        total: {
                            show: true,
                            label: 'Total',
                            color: common.chart.foreColor,
                            formatter: () => formatDays(total),
                        },
                    },
                },
            },
        },
        tooltip: {
            ...common.tooltip,
            y: { formatter: formatDays },
        },
        responsive: [{
            breakpoint: 640,
            options: {
                chart: { height: 300 },
                legend: { position: 'bottom', fontSize: '10px' },
                plotOptions: { pie: { donut: { size: '64%' } } },
            },
        }],
    };
}

function punctualityOptions(payload, common) {
    return {
        ...common,
        chart: { ...common.chart, type: 'bar' },
        legend: { ...common.legend, show: false },
        colors: [common.colors[2], common.colors[3], common.colors[1]],
        plotOptions: {
            bar: {
                horizontal: true,
                barHeight: '48%',
                distributed: true,
                borderRadius: 3,
            },
        },
        xaxis: {
            categories: payload.categories,
            min: 0,
            forceNiceScale: true,
            labels: { style: { colors: common.chart.foreColor, fontSize: '10px' } },
            axisBorder: { color: common.grid.borderColor },
            axisTicks: { color: common.grid.borderColor },
        },
        yaxis: {
            labels: {
                maxWidth: 145,
                style: { colors: common.chart.foreColor, fontSize: '10px' },
            },
        },
        grid: { ...common.grid, padding: { left: 0, right: 8, top: 0, bottom: 0 } },
        tooltip: common.tooltip,
    };
}

export function createPageChartOptions(element, payload, common) {
    switch (element.dataset.chartId) {
        case 'dashboard-punctuality':
            return punctualityOptions(payload, common);
        case 'dashboard-attendance':
        case 'attendance-report-attendance':
            return monthlyColumnOptions(payload, common);
        case 'dashboard-timeoff':
            return timeoffDistributionOptions(payload, common, false);
        case 'attendance-report-timeoff':
            return timeoffDistributionOptions(payload, common);
        default:
            return { ...common, chart: { ...common.chart, type: element.dataset.chartType || 'bar' } };
    }
}
