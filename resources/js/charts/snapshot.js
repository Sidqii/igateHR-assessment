import ApexCharts from 'apexcharts';
import { createCommonChartOptions, readChartTheme } from './config.js';

export async function createChartSnapshot(title, values) {
    const labels = Object.keys(values);
    const data = labels.map((label) => {
        const value = Number(values[label]);
        return Number.isFinite(value) ? Math.max(0, value) : 0;
    });
    const mount = document.createElement('div');
    mount.style.cssText = 'position:fixed;left:-10000px;top:0;width:720px;height:360px;';
    document.body.append(mount);

    const theme = readChartTheme();
    const common = createCommonChartOptions(theme, 360);
    let chart;
    try {
        chart = new ApexCharts(mount, {
            ...common,
            chart: { ...common.chart, type: 'bar', width: 720, height: 360, background: theme.surface },
            colors: [theme.chartPrimary],
            series: [{ name: title, data }],
            xaxis: { categories: labels, labels: { style: { colors: theme.ink, fontSize: '12px' } } },
            yaxis: { min: 0, labels: { style: { colors: theme.ink, fontSize: '12px' } } },
            legend: { show: false },
            title: { text: title, align: 'left', style: { color: theme.ink, fontSize: '18px', fontWeight: 700 } },
            plotOptions: { bar: { horizontal: false, columnWidth: '52%', borderRadius: 3 } },
            grid: { ...common.grid, padding: { left: 10, right: 10, top: 8, bottom: 0 } },
        });
        await chart.render();
        const { imgURI } = await chart.dataURI({ scale: 1 });
        if (!imgURI || !imgURI.startsWith('data:image/png;base64,')) {
            throw new Error('ApexCharts did not return a PNG snapshot.');
        }
        return imgURI;
    } finally {
        chart?.destroy();
        mount.remove();
    }
}
